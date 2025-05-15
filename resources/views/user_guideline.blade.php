@push('title') Content Note || @endpush
@extends('admin.layouts.admin')

@push('css-head')
<style>
    /* .user_guideline .horizontal-menu-wrapper{
        display: none;
    } */
    .user_guideline .content-wrapper{
        margin-top: 21px;
    }
    .horizontal-layout.navbar-floating:not(.blank-page) .app-content {
        padding: calc(2rem + 4.45rem* 2 + 1.3rem) 2rem 0 2rem !important;
    }
    html .user_guideline .content.app-content {
        padding: calc(0rem + 4.45rem + 1.3rem) 2rem 0 !important;
    }
    .user_guideline .guide_box{
        background: #fff;
        border-radius: 0.357rem;
        color: #625f6e;
        font-weight: 500;
    }
    .user_guideline .guide_box .box_top{
        background: #2e1153;
        padding: 3rem;
        border-top-left-radius: 0.357rem;
        border-top-right-radius: 0.357rem;
        color: #fff;
        font-size: .95rem;
    }
    .user_guideline .guide_box .box_top h1{
        font-size: 1.9rem;
    /*     margin-bottom: 21px; */
        font-weight: 600;
        color: #fff;
        margin-bottom: 0;
    }
    .user_guideline .guide_box .box_top p{
        color: #D5D5D5;
        font-weight: 500;
    }
    .user_guideline .guide_box .box_top .search_box {
        position: relative;
        display: flex;
        width: 100%;
    }
    .user_guideline .guide_box .box_top .search_box .left {
        width: calc(100% - 30px);
    }
    .user_guideline .guide_box .box_top .search_box .right {
        width: 30px;
        text-align: end;
    }
    .user_guideline .guide_box .box_top .search_box .fa-search{
        position: absolute;
        right: 2.15rem;
        top: 0;
        background: #e6e2ff;
        color: #472884;
        width: 2.1rem;
        height: 2.1rem;
        line-height: 2.1rem;
        text-align: center;
        border-radius: 0.357rem;
        font-size: 1rem;
        margin: 0.3rem;
        cursor: pointer;
    }
    .user_guideline .guide_box .box_top .search_box .fa-info-circle{
        color: #472884;
        font-size: 1.5rem;
        margin-top: .5rem;
    }
    .user_guideline .guide_box .box_top .img_box{
        position: relative;
        text-align: -webkit-center;
    }
    .user_guideline .guide_box .box_top .img_box .guide_book_shad{
        /* width: 59%;
        position: absolute;
        left: 21%;
        margin-top: 1%; */
    
        width: 10rem;
        height: 7rem;
        position: absolute;
        margin-top: -1.9rem;
        opacity: 0.5;
    }
    .user_guideline .guide_box .box_top .img_box .guide_book{
      
        position: absolute;
        width: 6rem;
        transform: rotate(15deg);
        margin-top: -2.75rem;
        margin-left: 3rem;
    }
    
   
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav {
        position: sticky;
        top: 5rem;
    
        height: calc(100vh - 6rem);
        overflow-y: scroll;
        overflow-x: hidden;
        border-top: none;
    }
    .scroll_bar {
      overflow: scroll;
      overflow-x: hidden;
    }
    .scroll_bar::-webkit-scrollbar {
      width: 7px;
    }
    .scroll_bar::-webkit-scrollbar-track {
      background: #fff;
      border-radius: 5px;
    }
    .scroll_bar::-webkit-scrollbar-thumb {
      /*background: #00a8ff;*/
      background: linear-gradient(90deg, rgba(183,180,212,1) 0%, rgb(165 164 181) 0%, #fff 75%);
      border-radius: 5px;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul {
        list-style-type: none;
        padding-left: 0;
        margin-top: .35rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li {
        border-bottom: 1px solid #e7e7ebbd;
        padding: .5rem 0 0.1rem;
        font-weight: 500;
        text-align: left;
        float: none;
        background: #fff;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li:first-child {
        padding-top: 0;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link{
        border: none;
        font-weight: 400;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link.active{
        font-weight: 600;
        color: #2e1153;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link .tab_box{
        /* height: 30px; */
        display: inline-block;
        white-space: normal;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link.active .tab_box{
        border-bottom: 2px solid #2e1153;
        /* padding-bottom: 4px; */
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link.active .tab_box::after{
        border-bottom: none;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link .tab_box::after {
        display      : block;
        content      : '';
        border-bottom: solid 2px #2e1153;
        transform    : scaleX(0);
        transition   : transform 300ms ease-in-out;
        padding-bottom: 4px;
        transform-origin: 0 50%;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link .tab_box:hover::after {
        transform: scaleX(1);
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li .nav-link.active .tab_box:hover::after{
        display      : block;
        content      : '';
        transform    : scaleX(0);
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .tab_content_components{
        border-radius: 0.357rem;
        /* background: #f0f2f6;
        padding: 21px; */
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .tab_content_components .tab-content{
        padding: 21px;
        border-radius: 0.357rem;
        background: #fff;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part{
    /*     background: #f0f2f6; */
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
        padding: 21px;
        left: 14px;
        position: relative;
    
        position: sticky;
        top: 8rem;
    /*     height: calc(100vh - 17rem); */
        border-radius: 0.357rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part{
        left: 14px;
    }
    
    .user_guideline .guide_box .content_box{
        padding: 4rem;
        font-size: .95rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines ul{
        list-style-type: none;
        padding-left: 0;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines ul li{
        margin-bottom: 2rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines ul li:last-child{
        margin-bottom: 0;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines ul li .img_guide{
        text-align: center;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines ul li:first-child .img_guide img{
        width: 70%;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines ul li .img_guide img{
        width: 100%;
        border: 1px solid #e5e5e5;
        padding: .5rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines ul li .img_guide .mt-2, .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .img_guide .mt-2{
        font-weight: 600;
    }
    .user_guideline .app-content.content{
        margin-bottom: 4rem;
    } 
    
    .user_guideline .content-header.row .content-header-left{
        z-index: 11;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .head{
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 2rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .sub_head{
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 2rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .definitions_ul {
        list-style-type: auto;
        margin-left: 3rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .definitions_ul li {
        padding-left: 1rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .definitions_ul li:nth-child(9) ul {
        margin-left: 1.5rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .option_ul {
        margin-left: 3rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .option_2_ul, .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .inbox_ul, .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .monitored_ul, .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .has_responded_ul {
        list-style-type: auto;
        margin-left: 3rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .option_2_ul .img_guide, .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .inbox_ul .img_guide {
        text-align: center;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .option_2_ul .img_guide img, .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .inbox_ul .img_guide img {
        width: 100%;
        border: 1px solid #e5e5e5;
        padding: .5rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .monitored_img_ul li .img_guide img{
        width: 100% !important;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .border_line{
        border-top: 1px solid #e7e7eb;
        margin-top: 2.5rem;
    }
    .user_guideline .guide_box .content_box .guideline_total .right_part .guidelines .monitored_ul{
        list-style-type: none;
    }
    .user_guideline .manual_download_btn{
        font-size: 1.75rem !important;
    }

    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li.submenu-item .nav-link{
        font-size: 12px;
        font-weight: 500;
    }
    .user_guideline .guide_box .content_box .guideline_total .left_part .tabs-section-nav ul li.submenu-item .nav-link.active .tab_box {
        border-bottom: 1px solid #2e1153;
        /* padding-bottom: 4px; */
    }
</style>
@endpush

@section('content')
<div class="page-content pr-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col md-12">
                <section class="user_guideline">
                  
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="guide_box">
                                <div class="box_top">
                                    <div class="row">
                                        <div class="col-12 col-sm-7 col-md-7 col-lg-7">
                                            <h1>CRM Knowledgebase</h1>
                                        </div>
                                        <div class="col-12 col-sm-5 col-md-5 col-lg-5">
                                            <div class="img_box">
                                                <img src="{{ asset('assets/custom/img/user_guide_book_icon_shadow.png') }}" class="guide_book_shad">
                                                <img src="{{ asset('assets/custom/img/user_guide_book_icon.png') }}" class="guide_book" style="padding-top: 27px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="content_box">
            
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row guideline_total">
                                                <div class="col-md-4 left_part">
                                                    <div class="tabs-section-nav scroll_bar">
                                                        <ul role="tablist">
                                                            @php
                                                                $grouped = collect($chapters)->groupBy('chapter_name');
                                                            @endphp
                                                    
                                                            @foreach($grouped as $chapterName => $items)
                                                                @php
                                                                    $hasSubChapters = collect($items)->where('sub_chapter_name', '!=', 'Parent')->count() > 0;
                                                                    $firstItem = $items[0];
                                                                @endphp
                                                    
                                                                <li class="nav-item">
                                                                    <a class="nav-link" data-tab="tab{{ $firstItem['chapter_id'] }}" data-chapter-id="{{ $firstItem['chapter_id'] }}" data-sub-chapter-id="null" data-title-name="{{ $chapterName }}">
                                                                        <div class="tab_box">{{ $chapterName }}</div>
                                                                    </a>
                                                    
                                                                    @if($hasSubChapters)
                                                                        <ul class="submenu">
                                                                            @foreach($items as $subItem)
                                                                                @if($subItem['sub_chapter_name'] != 'Parent')
                                                                                    <li class="nav-item submenu-item pl-3" data-parent="tab{{ $firstItem['chapter_id'] }}" style="display: none;">
                                                                                        {{-- <a class="nav-link" data-tab="tab{{ $firstItem['chapter_id'] }}p{{ $subItem['sub_chapter_id'] }}"> --}}
                                                                                            <a class="nav-link" data-chapter-id="{{ $firstItem['chapter_id'] }}" data-sub-chapter-id="{{ $subItem['sub_chapter_id'] }}" data-tab="tab{{ $firstItem['chapter_id'] }}p{{ $subItem['sub_chapter_id'] }}" data-title-name="{{ $subItem['sub_chapter_name'] }}">

                                                                                            <div class="tab_box">{{ $subItem['sub_chapter_name'] }}</div>
                                                                                        </a>
                                                                                    </li>
                                                                                @endif
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                                                                     
                                                </div>
                                                <div class="col-md-8 right_part">
                                                    <div class="tab_content_components">
                                                        <div class="tab-content">
                                                            <div id="tab-content-area">
                                                                <div class="guidelines">
                                                                    <div class="head">Loading...</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript">

    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.nav-link');
        const panes = document.querySelectorAll('.tab-pane');

        tabs.forEach(tab => {
            tab.addEventListener('click', function () {
                const selectedTab = this.getAttribute('data-tab');
                const isSubmenuItem = this.closest('.submenu-item') !== null;
                const parentItem = this.closest('.submenu-item')?.getAttribute('data-parent');

                // Remove all active classes
                tabs.forEach(t => t.classList.remove('active'));
                panes.forEach(p => p.classList.remove('active'));

                // Hide all submenu items
                const allSubmenus = document.querySelectorAll('.submenu-item');
                allSubmenus.forEach(item => item.style.display = 'none');

                // Show content pane
                const content = document.getElementById(selectedTab);
                if (content) content.classList.add('active');

                // Activate clicked tab
                this.classList.add('active');

                if (isSubmenuItem) {
                    // Highlight parent tab
                    const parentTab = document.querySelector(`.nav-link[data-tab="${parentItem}"]`);
                    if (parentTab) parentTab.classList.add('active');

                    // Show all submenu items under this parent
                    const relatedSubmenus = document.querySelectorAll(`.submenu-item[data-parent="${parentItem}"]`);
                    relatedSubmenus.forEach(item => item.style.display = 'block');
                } else {
                    // Show all submenu items under this tab
                    const relatedSubmenus = document.querySelectorAll(`.submenu-item[data-parent="${selectedTab}"]`);
                    relatedSubmenus.forEach(item => item.style.display = 'block');
                }
            });
        });
    });

    function switchToTab(tabId) {
    // Remove 'active' class from all nav-links
    document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));

    // Remove 'active' class from all tab content
    document.querySelectorAll('.tab-pane').forEach(el => el.classList.remove('active'));

    // Add 'active' to the correct nav-link
    document.getElementById(`${tabId}-link`).classList.add('active');

    // Add 'active' to the correct content pane
    document.getElementById(`${tabId}`).classList.add('active');

    // Optional: scroll to top of tab or focus
    document.getElementById(`${tabId}-link`).scrollIntoView({ behavior: 'smooth' });
}

</script>


<script>
$(document).ready(function() {
    function loadContent(chapterId, subChapterId, titleName) {
        // Show loading spinner
        $('#tab-content-area').html('<div class="guidelines"><div class="head">Loading...</div></div>');

        $.ajax({
            url: '/admin/manual-note', // Your API route
            method: 'GET',
            data: {
                chapter_id: chapterId,
                sub_chapter_id: subChapterId
            },
            success: function(response) {
                if (response.success) {
                    $('#tab-content-area').html(`
                        <div class="guidelines">
                            <div class="head">${titleName}</div>
                            <ul>
                                ${response.data.contents.map(item => `<li>${item}</li>`).join('')}
                            </ul>
                        </div>
                    `);
                } else {
                    $('#tab-content-area').html('<div class="guidelines"><div class="head">No Data Found!!!</div></div>');
                }
            },
            error: function(xhr) {
                $('#tab-content-area').html('<div class="guidelines"><div class="head">Error loading data.</div></div>');
            }
        });
    }

    // Click event
    $('.nav-link').click(function(e) {
        e.preventDefault();

        var chapterId = $(this).data('chapter-id');
        var subChapterId = $(this).data('sub-chapter-id');
        var titleName = $(this).data('title-name');

        $('.nav-link').removeClass('active'); // remove active from all
        $(this).addClass('active'); // add active to clicked one

        loadContent(chapterId, subChapterId, titleName);
    });

    // 🚀 Auto-click first menu (only visible menu, not submenu)
    var firstVisibleTab = $('.tabs-section-nav .nav-link').first();
    if (firstVisibleTab.length) {
        firstVisibleTab.trigger('click');
    }
});
</script>


@endpush
