<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\ManageMenu;
use App\Models\Page;
use App\Models\PageDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ManageMenuController extends Controller
{
    public function manageMenu()
    {
        $theme = basicControl()->theme ?? 'dark';
        $defaultLanguage = Language::where('default_status', true)->first();
        $data['pages'] = Page::with(['details' => function ($query) use ($defaultLanguage) {
            $query->where('language_id', $defaultLanguage->id);
        }])->where('template_name', $theme)->get();

        $data['languages'] = Language::whereIn('short_name', ['ar', 'en'])->orderBy('default_status', 'desc')->get();
        $data['headerMenus'] = ManageMenu::where('menu_section', 'header')->where('theme', $theme)->firstOrFail();
        $data['footerMenus'] = ManageMenu::where('menu_section', 'footer')->where('theme', $theme)->firstOrFail();
        return view('admin.frontend_management.manage-menu', $data);
    }

    public function headerMenuItemStore(Request $request)
    {
        $request->validate([
            'menu_item' => 'nullable|array',
        ]);

        try {
            $menu = ManageMenu::where('menu_section', 'header')->where('theme', basicControl()->theme)->firstOrFail();

            $response = $menu->update([
                'menu_items' => $request->menu_item
            ]);

            if (!$response) {
                throw new \Exception('Something went something, Please try again');
            }
            return back()->with('success', 'Header menu saved successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function footerMenuItemStore(Request $request)
    {
        $request->validate([
            'menu_item' => 'nullable|array',
        ]);
        try {
            $menu = ManageMenu::where('menu_section', 'footer')->where('theme', basicControl()->theme)->firstOrFail();

            $response = $menu->update([
                'menu_items' => $request->menu_item
            ]);

            if (!$response) {
                throw new \Exception('Something went something, Please try again');
            }
            return back()->with('success', 'Footer menu saved successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function addCustomLink(Request $request)
    {
        $rules = [
            'link_text' => 'required|string|min:2|max:100',
            'link' => 'required|url:http,https|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $addError = $validator->getMessageBag();
            $addError->add('errorMessage', 1);
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $pageForMenu = Page::create([
                'name' => strtolower($request->link_text),
                'slug' => null,
                'template_name' => basicControl()->theme,
                'home_name' => slug($request->link_text),
                'custom_link' => $request->link,
                'type' => 3
            ]);

            if (!$pageForMenu) {
                return back()->with('error', 'Something went wrong, when storing custom link data');
            }

            $defaultLanguage = Language::where('default_status', true)->first();
            $pageForMenu->details()->create([
                'language_id' => $defaultLanguage->id,
                'name' => $request->link_text,
            ]);

            return back()->with('success', 'Custom link added to the menu.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function updateCustomLink(Request $request, $id)
    {

        $language = Language::whereIn('short_name', ['ar', 'en'])->findOrFail($request->integer('language_id'));
        $languageId = $language->id;
        $validator = Validator::make($request->all(), [
            "link_text.$languageId" => 'required|string|min:2|max:100',
            "link.$languageId" => 'required|url:http,https|max:2048',
        ]);

        if ($validator->fails()) {
            $validator->errors()->add('errActive', $languageId);

            return back()->withInput()->withErrors($validator);
        }

        $page = Page::where('template_name', basicControl()->theme)->where('type', 3)->findOrFail($id);
        PageDetail::updateOrCreate(
            ['page_id' => $page->id, 'language_id' => $languageId],
            ['name' => $request->input("link_text.$languageId"), 'custom_link' => $request->input("link.$languageId")]
        );

        return back()->with('success', 'Custom menu updated successfully.');
    }

    public function deleteCustomLink(Request $request, $pageId)
    {
        $customPage = Page::where('template_name', basicControl()->theme)->findOrFail($pageId);

        $headerMenu = ManageMenu::where('menu_section', 'header')->where('theme', basicControl()->theme)->first();
        $footerMenu = ManageMenu::where('menu_section', 'footer')->where('theme', basicControl()->theme)->first();

        $lookingKey = $customPage->name;

        $headerMenu->update([
            'menu_items' => filterCustomLinkRecursive($headerMenu->menu_items, $lookingKey)
        ]);

        $footerMenu->update([
            'menu_items' => filterCustomLinkRecursive($footerMenu->menu_items, $lookingKey)
        ]);

        $customPage->delete();
        return back()->with('success', 'Custom link deleted from the menu.');
    }

    public function getCustomLinkData(Request $request)
    {
        $page = Page::where('template_name', basicControl()->theme)->where('type', 3)->findOrFail($request->integer('pageId'));
        $language = Language::whereIn('short_name', ['ar', 'en'])->findOrFail($request->integer('languageId'));
        $detail = PageDetail::withoutGlobalScope('language')->where('page_id', $page->id)
            ->where('language_id', $language->id)->orderBy('id')->first();

        return response()->json([
            'name' => $detail?->name ?? '',
            'custom_link' => $detail?->custom_link ?? $page->custom_link,
        ]);
    }
}
