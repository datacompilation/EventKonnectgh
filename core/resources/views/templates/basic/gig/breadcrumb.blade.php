@if (@$subcategory || @$category || @$sub2category)
    <div class="sub-cat-details__header-top">
        <div class="breadcrumb">
            <ul class="breadcrumb__list">
                <li class="breadcrumb__item">
                    <a class="breadcrumb__link" href="{{ route('gig.index') }}"><i class="las la-home fs-18"></i></a>
                </li>
                <li class="breadcrumb__item">
                    @if ($sub2category ?? false)
                        <a class="breadcrumb__link" href="{{ route('gig.sub2categories', $sub2category->id) }}">{{ $sub2category->name }}</a>
                    @elseif ($subcategory ?? false)
                        <a class="breadcrumb__link" href="{{ route('gig.subcategories', $subcategory->id) }}">{{ $subcategory->name }}</a>
                    @elseif ($category ?? false)
                        <a class="breadcrumb__link" href="{{ route('gig.categories', $category->id) }}">{{ $category->name }}</a>
                    @else
                        <span class="breadcrumb__text">@lang('Category not found')</span>
                    @endif
                </li>
                @if (@$subcategory)
                    <li class="breadcrumb__item">
                        <a class="breadcrumb__link"
                            href="{{ route('gig.subcategories', $subcategory->id) }}">{{ $subcategory->name }}</a>
                    </li>
                @endif
                @if (@$sub2category)
                    <li class="breadcrumb__item">
                        <span class="breadcrumb__text">{{ $sub2category->name }}</span>
                    </li>
                @endif
            </ul>
        </div>
        <div class="section-heading">
            @if (@$sub2category)
                <h2 class="section-heading__title">{{ $sub2category->name }}</h2>
            @elseif (@$subcategory)
                <h2 class="section-heading__title">{{ $subcategory->name }}</h2>
            @else
                <h2 class="section-heading__title">{{ $category->name }}</h2>
            @endif
        </div>
    </div>
@elseif(request()->search || request()->category == 'all')
    <div class="sub-cat-details__header-top">
        <div class="breadcrumb">
            <ul class="breadcrumb__list">
                <li class="breadcrumb__item">
                    <a class="breadcrumb__link" href="{{ route('gig.index') }}"><i class="las la-home fs-18"></i></a>
                </li>
                <li class="breadcrumb__item">
                    @if (request()->search)
                        <span>@lang('Search')</span>
                    @elseif(request()->category == 'all')
                        <span>@lang('All Categories')</span>
                    @endif
                </li>
            </ul>
        </div>
    </div>
@endif