@php($heroTitleLines = explode("\n", $page->hero_title, 2))
<span class="b-title-2 b-title-2_content-md">
  {{ $heroTitleLines[0] }}@if(isset($heroTitleLines[1]))<br>
  <span class="text-l-beige">{!! nl2br(e($heroTitleLines[1]), false) !!}</span>@endif
</span>
<div class="b-s-comfortable-territory__text text-24-16">
  <p>{!! nl2br(e($page->hero_subtitle), false) !!}</p>
</div>
