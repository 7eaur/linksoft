#!/usr/bin/env python3
"""Synthetic extraction/privacy tests; no PHP, shell or SQL execution."""
import json
import sys
import unittest
sys.dont_write_bytecode = True
from migration_boot_source import journal_names, php_calls, boot_selection

NAME = '2026_11_29_000000_create_language_catalog_overrides'

class ExtractionTests(unittest.TestCase):
    def test_explicit_journal_column_mapping(self):
        r = journal_names("INSERT INTO `migrations` (`batch`,`migration`,`id`) VALUES (9,'" + NAME + "',42);")
        self.assertEqual(r['names'], [NAME])
        self.assertEqual(r['unsupported'], [])
        self.assertNotIn('42', json.dumps(r))
    def test_unrelated_insert_not_exported(self):
        r = journal_names("INSERT INTO customers VALUES ('PRIVATE_SYNTHETIC_VALUE');")
        self.assertEqual(r['names'], [])
        self.assertNotIn('PRIVATE_SYNTHETIC_VALUE', json.dumps(r))
    def test_invalid_name_redacted_and_rejected(self):
        r = journal_names("INSERT INTO migrations (`migration`) VALUES ('PRIVATE_SYNTHETIC_VALUE');")
        self.assertEqual(len(r['unsupported']), 1)
        self.assertNotIn('PRIVATE_SYNTHETIC_VALUE', json.dumps(r))
    def test_implicit_columns_rejected(self):
        self.assertTrue(journal_names("INSERT INTO migrations VALUES (1,'"+NAME+"',1);")['unsupported'])
    def test_duplicates_visible(self):
        r = journal_names("INSERT INTO migrations (`migration`) VALUES ('"+NAME+"'),('"+NAME+"');")
        self.assertEqual(r['duplicate_names'], [NAME])
        self.assertEqual(r['name_occurrences'], 2)
    def test_scopes_comments_and_strings(self):
        text = '''<?php class M { public function up() {
        // Schema::create('fake1', 1);
        $s = "Schema::create('fake2', 1)";
        Schema::create("real_table", function ($t) { $t->string('x'); });
        } public function down() { Schema::dropIfExists('real_table'); } }'''
        r = php_calls(text)
        self.assertEqual([(x['table'],x['scope']) for x in r['calls']], [('real_table','up'),('real_table','down')])
    def test_dynamic_and_raw_sql_not_exported(self):
        r = php_calls("<?php function up() { Schema::create('prefix_' . $s, $cb); DB::statement('PRIVATE_SYNTHETIC_VALUE'); }")
        self.assertEqual(r['calls'][0]['table'], 'DYNAMIC_OR_NON_SIMPLE_ARGUMENT')
        self.assertNotIn('PRIVATE_SYNTHETIC_VALUE', json.dumps(r))
    def test_unsupported_php_visible(self):
        self.assertTrue(php_calls("<?php function up() { Schema::connection('x'); }")['unsupported'])
    def test_boot_only_migrate_command(self):
        r = boot_selection('catalog_migration='+NAME+'\n# php artisan migrate --force\necho php artisan migrate\nphp artisan migrate --force \\\n --path="database/migrations/$catalog_migration.php"\n')
        self.assertEqual(len(r['migrate_commands']), 1)
        self.assertEqual(r['migrate_commands'][0]['selected_names'], [NAME])
    def test_boot_unresolved_variable_visible(self):
        r = boot_selection('php artisan migrate --path="database/migrations/$unknown.php"')
        self.assertEqual(r['migrate_commands'][0]['unresolved_path_variables'], ['unknown'])

if __name__ == '__main__':
    unittest.main()
