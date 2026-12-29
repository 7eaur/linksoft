#!/usr/bin/env python3
"""Synthetic parser tests only. No application, SQL engine, database or network."""
import json
import sys
import unittest

sys.dont_write_bytecode = True
from ddl_source_census import parse_sql


class DdlSourceCensusTests(unittest.TestCase):
    def test_types_null_default_and_table_options(self):
        r = parse_sql("CREATE TABLE `t` (`id` bigint UNSIGNED NOT NULL, `n` decimal(12,4) DEFAULT -1, `s` varchar(31) DEFAULT '', `when` timestamp NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;")
        t = r['tables']['t']
        self.assertEqual(t['columns']['n']['type_numbers'], ['12', '4'])
        self.assertEqual(t['columns']['n']['default'], {'kind': 'NUMBER', 'value': '-1'})
        self.assertEqual(t['columns']['id']['nullable_clause'], 'NOT NULL')
        self.assertTrue(t['columns']['id']['unsigned'])
        self.assertEqual(t['columns']['s']['default']['kind'], 'EMPTY_STRING')
        self.assertEqual(t['columns']['when']['default']['function'], 'CURRENT_TIMESTAMP')
        self.assertEqual(t['options']['charset'], 'utf8mb4')

    def test_alter_keys_and_modify_do_not_duplicate_column(self):
        r = parse_sql("CREATE TABLE `t` (`id` int NOT NULL, `name` varchar(80)); ALTER TABLE `t` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `name_unique` (`name`), ADD KEY `name_prefix` (`name`(10)); ALTER TABLE `t` MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123456;")
        t = r['tables']['t']
        self.assertEqual(len(t['columns']), 2)
        self.assertTrue(t['columns']['id']['auto_increment'])
        self.assertEqual(t['columns']['id']['data_type'], 'bigint')
        self.assertEqual([c['kind'] for c in t['constraints']], ['PRIMARY', 'UNIQUE', 'INDEX'])
        self.assertEqual(t['constraints'][2]['prefix_lengths'], ['10'])
        self.assertNotIn('123456', json.dumps(r))

    def test_insert_strings_cannot_inject_fake_ddl(self):
        r = parse_sql("CREATE TABLE `safe` (`id` int); INSERT INTO `safe` VALUES ('CREATE TABLE `fake` (`password` text);', 'SYNTHETIC_ROW_PRIVATE');")
        self.assertEqual(set(r['tables']), {'safe'})
        self.assertNotIn('SYNTHETIC_ROW_PRIVATE', json.dumps(r))
        self.assertNotIn('password', json.dumps(r))

    def test_nonempty_defaults_enum_members_comments_and_checks_are_not_exported(self):
        marker = 'SYNTHETIC_DEFAULT_PRIVATE'
        r = parse_sql(f"CREATE TABLE `safe` (`v` varchar(80) DEFAULT '{marker}' COMMENT '{marker}', `e` enum('a','{marker}') DEFAULT 'a', `j` longtext CHECK (`j` <> '{marker}'), CONSTRAINT `chk` CHECK (`v` <> '{marker}')) COMMENT='{marker}';")
        self.assertNotIn(marker, json.dumps(r))
        self.assertEqual(r['tables']['safe']['columns']['e']['member_count'], 2)
        self.assertEqual(r['tables']['safe']['columns']['j']['check_count'], 1)
        self.assertEqual(r['tables']['safe']['constraints'][0]['expression'], 'NOT_EXPORTED')

    def test_comments_escaped_quotes_and_semicolons(self):
        r = parse_sql("-- CREATE TABLE `fake` (`x` int);\n/* ALTER TABLE fake; */ CREATE TABLE `t` (`x` text DEFAULT 'a;it''s\\\'not DDL'); # CREATE TABLE fake;\n")
        self.assertEqual(set(r['tables']), {'t'})
        self.assertEqual(r['tables']['t']['create_line'], 2)
        self.assertEqual(r['tables']['t']['columns']['x']['default']['kind'], 'NONEMPTY_STRING_NOT_EXPORTED')

    def test_composite_foreign_key_actions(self):
        r = parse_sql("CREATE TABLE `t` (`a` int, `b` int); ALTER TABLE `t` ADD CONSTRAINT `fk_pair` FOREIGN KEY (`a`,`b`) REFERENCES `parent` (`x`,`y`) ON DELETE CASCADE ON UPDATE SET NULL;")
        fk = r['tables']['t']['constraints'][0]
        self.assertEqual(fk['columns'], ['a', 'b'])
        self.assertEqual(fk['references_columns'], ['x', 'y'])
        self.assertEqual(fk['on_delete'], 'CASCADE')
        self.assertEqual(fk['on_update'], 'SET NULL')

    def test_add_column_and_drop_table(self):
        r = parse_sql("CREATE TABLE `t` (`id` int); ALTER TABLE `t` ADD COLUMN `note` text; CREATE TABLE `old` (`id` int); DROP TABLE IF EXISTS `old`;")
        self.assertEqual(set(r['tables']), {'t'})
        self.assertEqual(set(r['tables']['t']['columns']), {'id', 'note'})

    def test_unsupported_ddl_is_reported_without_raw_text(self):
        r = parse_sql("CREATE TABLE `t` (`id` int); ALTER TABLE `t` RENAME TO `SYNTHETIC_UNSUPPORTED_PRIVATE`;")
        self.assertEqual(len(r['unsupported_ddl']), 1)
        self.assertNotIn('SYNTHETIC_UNSUPPORTED_PRIVATE', json.dumps(r))

    def test_malformed_quote_fails_without_echoing_value(self):
        with self.assertRaisesRegex(ValueError, '^Unterminated SQL quoted token$'):
            parse_sql("CREATE TABLE `t` (`v` text DEFAULT 'SYNTHETIC_UNTERMINATED_PRIVATE")

    def test_executable_comment_ddl_cannot_be_silently_ignored(self):
        with self.assertRaisesRegex(ValueError, '^DDL inside executable SQL comment is not supported$'):
            parse_sql('/*!50000 CREATE TABLE hidden (id int) */;')


if __name__ == '__main__':
    unittest.main()
