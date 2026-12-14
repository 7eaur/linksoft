<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogDetails;
use App\Models\Content;
use App\Models\Page;
use App\Models\PageDetail;
use Illuminate\Http\Request;
use App\Services\LocalizedSeo;

class BlogController extends Controller
{

    public function blog(Request $request, $slug = null)
    {
        $page = Page::where('slug', 'blog')->where('template_name', getTheme())->firstOrFail();
        $detail = PageDetail::with('language')->where('page_id', $page->id)->first();
        $locale = app()->getLocale();
        $name = $detail?->language?->short_name === $locale ? $detail->name : __('Blog');
        $data['pageSeo'] = LocalizedSeo::forView($page, $name, $locale, [
            'meta_image' => getFile($page->meta_image_driver, $page->meta_image),
            'breadcrumb_image' => $page->breadcrumb_status ? getFile($page->breadcrumb_image_driver, $page->breadcrumb_image) : null,
        ]);

        $data['blogs'] = Blog::with('category', 'details')
            ->when($slug != null, function ($query) use ($slug) {
                $query->whereHas('category', function ($qq) use ($slug) {
                    $qq->where('slug', $slug);
                });
            })
            ->when(isset($request->search),  function ($query) use ($request) {
                $query->whereHas('details', function ($qq) use($request) {
                    $qq->where('title', 'like', '%' . $request->search . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(basicControl()->paginate);


        return view(template() . 'blog', $data);
    }

    public function blogDetails(Request $request, $slug = null)
    {
        abort_if(!$slug, 404);
        $data['blogDetails'] = BlogDetails::with('blog', 'language')
            ->whereHas('blog', function ($query) use($slug) {
                $query->where('slug', $slug);
            })->firstOrFail();

        $data['popularContentDetails'] = BlogDetails::with('blog')
            ->where('id', '!=', $data['blogDetails']->id)
            ->when(isset($request->title), function ($query) use ($request) {
                return $query->where('title', 'LIKE', '%' . $request->title . '%');
            })
            ->take(3)->latest()
            ->get();

        $data['categories'] = BlogCategory::withCount(['blogs'])->get();

        $blogDetails = $data['blogDetails'];
        $blog = $blogDetails->blog;
        $locale = app()->getLocale();
        $name = $blogDetails->language?->short_name === $locale ? $blogDetails->title : __('Blog Details');
        $data['pageSeo'] = LocalizedSeo::forView($blog, $name, $locale, [
            'meta_image' => getFile($blog->meta_image_driver, $blog->meta_image),
            'breadcrumb_image' => $blog->breadcrumb_status ? getFile($blog->breadcrumb_image_driver, $blog->breadcrumb_image) : null,
        ]);

        return view(template() . 'blog_details', $data);
    }
}
