<meta content="{{ !empty($pageSeo['uses_localized_seo']) ? ($pageSeo['meta_description'] ?? '') : __($pageSeo['meta_description'] ?? '') }}" name="description">
<meta
    content="{{ is_array(@$pageSeo['meta_keywords']) ? implode(', ', @$pageSeo['meta_keywords']) : @$pageSeo['meta_keywords'] }}"
    name="keywords">
<meta name="theme-color" content="{{ basicControl()->primary_color }}">
<meta name="author" content="{{basicControl()->site_title}}">
<meta name="robots" content="{{ isset($pageSeo['meta_robots']) ? $pageSeo['meta_robots'] : 'index,follow' }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ isset(basicControl()->site_title) ? basicControl()->site_title : '' }}">
<meta property="og:title" content="{{ !empty($pageSeo['uses_localized_seo']) ? ($pageSeo['meta_title'] ?? '') : __($pageSeo['meta_title'] ?? '') }}">
<meta property="og:description" content="{{ !empty($pageSeo['uses_localized_seo']) ? ($pageSeo['og_description'] ?? '') : __($pageSeo['og_description'] ?? '') }}">
<meta property="og:image" content="{{  @$pageSeo['meta_image']}}">

<meta name="twitter:card" content="{{ !empty($pageSeo['uses_localized_seo']) ? ($pageSeo['meta_title'] ?? '') : __($pageSeo['meta_title'] ?? '') }}">
<meta name="twitter:title" content="{{ !empty($pageSeo['uses_localized_seo']) ? ($pageSeo['meta_title'] ?? '') : __($pageSeo['meta_title'] ?? '') }}">
<meta name="twitter:description"
      content="{{ !empty($pageSeo['uses_localized_seo']) ? ($pageSeo['meta_description'] ?? '') : __($pageSeo['meta_description'] ?? '') }}">
<meta name="twitter:image" content="{{  @$pageSeo['meta_image'] }}">


