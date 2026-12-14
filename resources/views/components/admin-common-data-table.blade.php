@props([
    'id' => 'myDataTable',
    'class' => '',
    'headers' => [],
    'columns' => [],
    'data' => [],
    'showFilters' => false,
    'order' => '[]',
    'filterStatusOptions' => null,  // array of ['value'=>'...','label'=>'...'] or null to use default EducatorStatus options
    'showStatusFilter' => true,
    'filterCourseOptions' => null,  // array of ['value'=>'...','label'=>'...']
    'filterCategoryOptions' => null, // array of ['value'=>'...','label'=>'...']
    'filterSubcategoryOptions' => null, // array of ['value'=>'...','label'=>'...','category_id'=>'...']
])

<link rel="stylesheet" href="{{ asset('assets/panelFiles/common-data-table.css') }}?v={{ time() }}">

@if($showFilters)
    <!-- Filter Sidebar Drawer -->
    <div class="filter-sidebar-overlay" id="overlay-{{ $id }}"></div>
    <div class="filter-sidebar-drawer" id="drawer-{{ $id }}">
        <div class="filter-sidebar-header">
            <h5><i class="fa-solid fa-sliders mr-2" style="color: #6366f1;"></i> Filter Options</h5>
            <button type="button" class="filter-sidebar-close" id="closeFilters-{{ $id }}">&times;</button>
        </div>
        <div class="filter-sidebar-body">
            @if(!empty($filterCategoryOptions))
                <div class="filter-group">
                    <label for="categoryFilter-{{ $id }}"><i class="fa-solid fa-shapes mr-1" style="color: #6366f1;"></i> Category</label>
                    <select id="categoryFilter-{{ $id }}" class="form-control">
                        <option value="all" {{ request('category_id') === 'all' || !request()->has('category_id') ? 'selected' : '' }}>All Categories</option>
                        @foreach($filterCategoryOptions as $cat)
                            <option value="{{ $cat['value'] }}" {{ (string)request('category_id') === (string)$cat['value'] ? 'selected' : '' }}>{{ $cat['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if(!empty($filterSubcategoryOptions))
                <div class="filter-group">
                    <label for="subcategoryFilter-{{ $id }}"><i class="fa-solid fa-layer-group mr-1" style="color: #6366f1;"></i> Sub-Category</label>
                    <select id="subcategoryFilter-{{ $id }}" class="form-control">
                        <option value="all" {{ request('subcategory_id') === 'all' || !request()->has('subcategory_id') ? 'selected' : '' }}>All Sub-Categories</option>
                        @foreach($filterSubcategoryOptions as $sub)
                            <option value="{{ $sub['value'] }}" data-category-id="{{ $sub['category_id'] ?? '' }}" {{ (string)request('subcategory_id') === (string)$sub['value'] ? 'selected' : '' }}>{{ $sub['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if(!empty($filterCourseOptions))
                @php
                    $courseLabelName = $filterCourseLabel ?? 'Course';
                    $coursePluralLabel = \Illuminate\Support\Str::plural($courseLabelName);
                    $defaultCourseAllLabel = 'All ' . $coursePluralLabel;
                @endphp
                <div class="filter-group">
                    <label><i class="fa-solid {{ $filterCourseIcon ?? 'fa-graduation-cap' }} mr-1" style="color: #6366f1;"></i> {{ $courseLabelName }}</label>
                    <div class="common-searchable-select" id="searchableCourseSelect-{{ $id }}" style="position: relative;">
                        <!-- Hidden input storing the selected value -->
                        <input type="hidden" id="courseFilter-{{ $id }}" value="{{ request('course_id', 'all') }}">

                        @php
                            $selectedCourseId = request('course_id');
                            $selectedCourseLabel = $defaultCourseAllLabel;
                            if ($selectedCourseId && $selectedCourseId !== 'all') {
                                foreach ($filterCourseOptions as $opt) {
                                    if ((string)$opt['value'] === (string)$selectedCourseId) {
                                        $selectedCourseLabel = $opt['label'];
                                        break;
                                    }
                                }
                            }
                        @endphp

                        <!-- Trigger Button -->
                        <button type="button" class="form-control searchable-select-trigger d-flex justify-content-between align-items-center" style="background: #fff; cursor: pointer; text-align: left; height: 38px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 12px; font-size: 0.875rem;">
                            <span class="searchable-select-label text-truncate" style="color: {{ $selectedCourseId && $selectedCourseId !== 'all' ? '#0f172a' : '#475569' }}; font-weight: {{ $selectedCourseId && $selectedCourseId !== 'all' ? '600' : '400' }};">
                                {{ $selectedCourseLabel }}
                            </span>
                            <i class="fa-solid fa-chevron-down" style="font-size: 0.72rem; color: #94a3b8; transition: transform 0.2s ease;"></i>
                        </button>

                        <!-- Dropdown Menu with Search inside -->
                        <div class="searchable-select-dropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.15), 0 8px 10px -6px rgba(0,0,0,0.1); z-index: 1050; overflow: hidden;">
                            <!-- Search box inside dropdown -->
                            <div style="padding: 8px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; position: relative;">
                                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); font-size: 0.75rem; color: #94a3b8; pointer-events: none;"></i>
                                <input type="text" class="form-control form-control-sm searchable-select-search" placeholder="Search {{ strtolower($courseLabelName) }}..." style="padding-left: 30px; font-size: 0.82rem; height: 32px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            </div>

                            <!-- Options List -->
                            <div class="searchable-select-options" style="max-height: 200px; overflow-y: auto; padding: 4px;">
                                <div class="searchable-select-item {{ !$selectedCourseId || $selectedCourseId === 'all' ? 'selected' : '' }}" data-value="all" data-label="{{ $defaultCourseAllLabel }}" style="padding: 8px 12px; font-size: 0.84rem; cursor: pointer; border-radius: 5px; color: #334155; font-weight: 500; display: flex; align-items: center; justify-content: space-between;">
                                    <span>{{ $defaultCourseAllLabel }}</span>
                                    <i class="fa-solid fa-check check-icon" style="color: #6366f1; font-size: 0.75rem; {{ !$selectedCourseId || $selectedCourseId === 'all' ? '' : 'display: none;' }}"></i>
                                </div>
                                @foreach($filterCourseOptions as $opt)
                                    @php $isSelected = (string)$selectedCourseId === (string)$opt['value']; @endphp
                                    <div class="searchable-select-item {{ $isSelected ? 'selected' : '' }}" 
                                         data-value="{{ $opt['value'] }}" 
                                         data-label="{{ e($opt['label']) }}" 
                                         data-category-id="{{ $opt['category_id'] ?? '' }}" 
                                         data-subcategory-id="{{ $opt['subcategory_id'] ?? '' }}" 
                                         style="padding: 8px 12px; font-size: 0.84rem; cursor: pointer; border-radius: 5px; color: #334155; font-weight: {{ $isSelected ? '600' : '400' }}; background: {{ $isSelected ? '#eef2ff' : 'transparent' }}; display: flex; align-items: center; justify-content: space-between;">
                                        <span class="text-truncate mr-2">{{ $opt['label'] }}</span>
                                        <i class="fa-solid fa-check check-icon" style="color: #6366f1; font-size: 0.75rem; {{ $isSelected ? '' : 'display: none;' }}"></i>
                                    </div>
                                @endforeach
                                <div class="searchable-select-empty" style="display: none; padding: 12px; text-align: center; color: #94a3b8; font-size: 0.8rem;">
                                    No {{ strtolower($coursePluralLabel) }} found
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            {{-- @if(!empty($filterCategoryOptions))
                <div class="filter-group">
                    <label><i class="fa-solid fa-shapes mr-1" style="color: #6366f1;"></i> Parent Category</label>
                    <div class="common-searchable-select" id="searchableCategorySelect-{{ $id }}" style="position: relative;">
                        <!-- Hidden input storing the selected value -->
                        <input type="hidden" id="categoryFilter-{{ $id }}" value="{{ request('category_id', 'all') }}">

                        @php
                            $selectedCatId = request('category_id');
                            $selectedCatLabel = 'All Categories';
                            if ($selectedCatId && $selectedCatId !== 'all') {
                                foreach ($filterCategoryOptions as $opt) {
                                    if ((string)$opt['value'] === (string)$selectedCatId) {
                                        $selectedCatLabel = $opt['label'];
                                        break;
                                    }
                                }
                            }
                        @endphp

                        <!-- Trigger Button -->
                        <button type="button" class="form-control searchable-select-trigger d-flex justify-content-between align-items-center" style="background: #fff; cursor: pointer; text-align: left; height: 38px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 12px; font-size: 0.875rem;">
                            <span class="searchable-select-label text-truncate" style="color: {{ $selectedCatId && $selectedCatId !== 'all' ? '#0f172a' : '#475569' }}; font-weight: {{ $selectedCatId && $selectedCatId !== 'all' ? '600' : '400' }};">
                                {{ $selectedCatLabel }}
                            </span>
                            <i class="fa-solid fa-chevron-down" style="font-size: 0.72rem; color: #94a3b8; transition: transform 0.2s ease;"></i>
                        </button>

                        <!-- Dropdown Menu with Search inside -->
                        <div class="searchable-select-dropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.15), 0 8px 10px -6px rgba(0,0,0,0.1); z-index: 1050; overflow: hidden;">
                            <div style="padding: 8px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; position: relative;">
                                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); font-size: 0.75rem; color: #94a3b8; pointer-events: none;"></i>
                                <input type="text" class="form-control form-control-sm searchable-select-search" placeholder="Search category..." style="padding-left: 30px; font-size: 0.82rem; height: 32px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            </div>

                            <div class="searchable-select-options" style="max-height: 200px; overflow-y: auto; padding: 4px;">
                                <div class="searchable-select-item {{ !$selectedCatId || $selectedCatId === 'all' ? 'selected' : '' }}" data-value="all" data-label="All Categories" style="padding: 8px 12px; font-size: 0.84rem; cursor: pointer; border-radius: 5px; color: #334155; font-weight: 500; display: flex; align-items: center; justify-content: space-between;">
                                    <span>All Categories</span>
                                    <i class="fa-solid fa-check check-icon" style="color: #6366f1; font-size: 0.75rem; {{ !$selectedCatId || $selectedCatId === 'all' ? '' : 'display: none;' }}"></i>
                                </div>
                                @foreach($filterCategoryOptions as $opt)
                                    @php $isCatSelected = (string)$selectedCatId === (string)$opt['value']; @endphp
                                    <div class="searchable-select-item {{ $isCatSelected ? 'selected' : '' }}" data-value="{{ $opt['value'] }}" data-label="{{ e($opt['label']) }}" style="padding: 8px 12px; font-size: 0.84rem; cursor: pointer; border-radius: 5px; color: #334155; font-weight: {{ $isCatSelected ? '600' : '400' }}; background: {{ $isCatSelected ? '#eef2ff' : 'transparent' }}; display: flex; align-items: center; justify-content: space-between;">
                                        <span class="text-truncate mr-2">{{ $opt['label'] }}</span>
                                        <i class="fa-solid fa-check check-icon" style="color: #6366f1; font-size: 0.75rem; {{ $isCatSelected ? '' : 'display: none;' }}"></i>
                                    </div>
                                @endforeach
                                <div class="searchable-select-empty" style="display: none; padding: 12px; text-align: center; color: #94a3b8; font-size: 0.8rem;">
                                    No categories found
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif --}}
            @if($showStatusFilter && $filterStatusOptions !== false)
                <div class="filter-group">
                    <label for="statusFilter-{{ $id }}"><i class="fa-solid fa-filter mr-1" style="color: #6366f1;"></i> Status</label>
                    <select id="statusFilter-{{ $id }}" class="form-control">
                        <option value="all" {{ request('status') === 'all' || !request()->has('status') ? 'selected' : '' }}>All Status</option>
                        @if($filterStatusOptions)
                            @foreach($filterStatusOptions as $opt)
                                <option value="{{ $opt['value'] }}" {{ request('status') === $opt['value'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                            @endforeach
                        @else
                            <option value="{{ \App\Enums\EducatorStatus::UNDER_REVIEW->value }}" {{ request('status') === \App\Enums\EducatorStatus::UNDER_REVIEW->value ? 'selected' : '' }}>Under Review</option>
                            <option value="{{ \App\Enums\EducatorStatus::PROCESSING->value }}" {{ request('status') === \App\Enums\EducatorStatus::PROCESSING->value ? 'selected' : '' }}>Processing</option>
                            <option value="{{ \App\Enums\EducatorStatus::VERIFIED->value }}" {{ request('status') === \App\Enums\EducatorStatus::VERIFIED->value ? 'selected' : '' }}>Verified</option>
                            <option value="{{ \App\Enums\EducatorStatus::INACTIVE->value }}" {{ request('status') === \App\Enums\EducatorStatus::INACTIVE->value ? 'selected' : '' }}>Inactive</option>
                            <option value="{{ \App\Enums\EducatorStatus::INTERVIEW_SCHEDULED->value }}" {{ request('status') === \App\Enums\EducatorStatus::INTERVIEW_SCHEDULED->value ? 'selected' : '' }}>Interview Scheduled</option>
                        @endif
                    </select>
                </div>
            @endif
            
            <div class="filter-group">
                <label for="startDateFilter-{{ $id }}"><i class="fa-solid fa-calendar-day mr-1" style="color: #6366f1;"></i> From Date</label>
                <input type="date" id="startDateFilter-{{ $id }}" class="form-control" value="{{ request('start_date') }}">
            </div>

            <div class="filter-group">
                <label for="endDateFilter-{{ $id }}"><i class="fa-solid fa-calendar-day mr-1" style="color: #6366f1;"></i> To Date</label>
                <input type="date" id="endDateFilter-{{ $id }}" class="form-control" value="{{ request('end_date') }}">
            </div>
        </div>
        <div class="filter-sidebar-footer">
            <button type="button" id="applyFilters-{{ $id }}" class="btn btn-primary">
                <i class="fa-solid fa-check"></i> Apply Filters
            </button>
            <button type="button" id="resetFilters-{{ $id }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrows-rotate"></i> Reset
            </button>
        </div>
    </div>
@endif

<div class="common-table-wrapper">
    <!-- Table Loading Overlay -->
    <div class="table-loading-overlay active" id="loadingOverlay-{{ $id }}">
        <div class="table-loading-spinner"></div>
    </div>
    <div class="common-table-container">
        <table class="common-table {{ $class }}" id="{{ $id }}">
            <thead class="common-table-thead">
                <tr>
                    @foreach($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    $count = 1;
                    if (is_object($data) && method_exists($data, 'firstItem') && $data->firstItem()) {
                        $count = $data->firstItem();
                    }
                @endphp
                @foreach($data as $row)
                    @php
                        $isCoreRow = (int) data_get($row, 'is_core_educator', 0) === 1;
                        $rowIdVal = data_get($row, 'educator_id', data_get($row, 'id'));
                    @endphp
                    <tr class="common-table-row {{ $isCoreRow ? 'core-educator-row' : '' }}" data-educator-id="{{ $rowIdVal }}">
                        @foreach($columns as $col)
                            @php
                                $cellClass = $col['class'] ?? '';
                            @endphp
                            <td class="{{ $cellClass }}">
                                @if($col['type'] === 'serial')
                                    {{ $count }}

                                @elseif($col['type'] === 'text')
                                    @php
                                        $val = data_get($row, $col['field']);
                                    @endphp
                                    {{ $val ?? '—' }}

                                @elseif($col['type'] === 'truncated_text')
                                    @php
                                        $rawText = data_get($row, $col['field']);
                                        $limit   = $col['limit'] ?? 100;
                                        $suffix  = $col['suffix'] ?? '...';
                                        $display = $rawText ? Str::limit(strip_tags($rawText), $limit, $suffix) : '—';
                                    @endphp
                                    <span class="text-muted" style="font-size:0.88rem;">{{ $display }}</span>

                                @elseif($col['type'] === 'html')
                                    @php
                                        $val = data_get($row, $col['field']);
                                    @endphp
                                    {!! $val !!}

                                @elseif($col['type'] === 'image')
                                    @php
                                        $imageUrl = data_get($row, $col['field']);
                                        $fallback = $col['fallback'] ?? null;
                                        $hasImage = $imageUrl && trim($imageUrl) !== '' && !str_contains($imageUrl, 'add-new-user') && !str_starts_with($imageUrl, 'fa-');
                                    @endphp
                                    @if($hasImage)
                                        <img class="common-table-combo-img" src="{{ filter_var($imageUrl, FILTER_VALIDATE_URL) ? $imageUrl : asset($imageUrl) }}" alt="Profile">
                                    @elseif($fallback && str_starts_with($fallback, 'fa-'))
                                        <span class="common-table-combo-img d-inline-flex align-items-center justify-content-center" style="background: #ede9fe; color: #7c3aed; border: 1px solid #ddd6fe; border-radius: 50%; font-size: 1.1rem; width: 38px; height: 38px; min-width: 38px;">
                                            <i class="{{ $fallback }}"></i>
                                        </span>
                                    @else
                                        <svg class="common-table-combo-img" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="padding: 4px;">
                                            <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="#7c3aed"/>
                                        </svg>
                                    @endif

                                @elseif($col['type'] === 'combo')
                                    @php
                                        $title = data_get($row, $col['title_field']);
                                        $subtitle = !empty($col['subtitle_field']) ? data_get($row, $col['subtitle_field']) : null;
                                    @endphp
                                    <div class="common-table-combo">
                                        <div class="common-table-combo-info" data-title="{{ $title }}">
                                            <span class="common-table-combo-title">{{ $title }}</span>
                                            @if($subtitle)
                                                <span class="common-table-combo-subtitle">{{ $subtitle }}</span>
                                            @endif
                                        </div>
                                    </div>

                                @elseif($col['type'] === 'image_combo')
                                    @php
                                        $imageUrl = data_get($row, $col['image_field']);
                                        $title = data_get($row, $col['title_field']);
                                        $subtitle = !empty($col['subtitle_field']) ? data_get($row, $col['subtitle_field']) : null;
                                        $fallback = $col['fallback'] ?? null;
                                        $hasImage = $imageUrl && trim($imageUrl) !== '' && !str_contains($imageUrl, 'add-new-user') && !str_starts_with($imageUrl, 'fa-');
                                        $isCoreEducator = (int) data_get($row, 'is_core_educator', 0) === 1;
                                    @endphp
                                    <div class="common-table-combo">
                                        <div class="position-relative d-inline-block">
                                            @if($hasImage)
                                                <img class="common-table-combo-img" src="{{ filter_var($imageUrl, FILTER_VALIDATE_URL) ? $imageUrl : asset($imageUrl) }}" alt="{{ $title }}">
                                            @elseif($fallback && str_starts_with($fallback, 'fa-'))
                                                <span class="common-table-combo-img d-inline-flex align-items-center justify-content-center" style="background: #ede9fe; color: #7c3aed; border: 1px solid #ddd6fe; border-radius: 50%; font-size: 1.1rem; width: 38px; height: 38px; min-width: 38px;">
                                                    <i class="{{ $fallback }}"></i>
                                                </span>
                                            @else
                                                <svg class="common-table-combo-img" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="padding: 4px;">
                                                    <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="#7c3aed"/>
                                                </svg>
                                            @endif
                                            <span class="core-avatar-star core-star-badge" style="{{ $isCoreEducator ? '' : 'display: none;' }}" title="Core Educator">
                                                <i class="fa-solid fa-star"></i>
                                            </span>
                                        </div>
                                        <div class="common-table-combo-info" data-title="{{ $title }}">
                                            <span class="common-table-combo-title d-flex align-items-center">
                                                <span class="educator-name-text">{{ $title }}</span>
                                                <i class="fa-solid fa-star core-title-star core-star-icon" style="{{ $isCoreEducator ? '' : 'display: none;' }}" title="Core Educator"></i>
                                            </span>
                                            @if($subtitle)
                                                <span class="common-table-combo-subtitle">{{ $subtitle }}</span>
                                            @endif
                                        </div>
                                    </div>

                                @elseif($col['type'] === 'date')
                                    @php
                                        $rawVal = data_get($row, $col['field']);
                                        $format = $col['format'] ?? 'd-M-Y';
                                        $isTimestamp = $col['is_timestamp'] ?? false;
                                        if ($isTimestamp) {
                                            $formattedDate = $rawVal ? date($format, (int)$rawVal) : '—';
                                        } else {
                                            $formattedDate = $rawVal ? \Carbon\Carbon::parse($rawVal)->format($format) : '—';
                                        }
                                    @endphp
                                    <span style="color:#64748b; font-size:0.87rem;">{{ $formattedDate }}</span>

                                @elseif($col['type'] === 'status')
                                    @php
                                        $val = data_get($row, $col['field']);
                                        if ($val instanceof \BackedEnum) {
                                            $val = $val->value;
                                        }
                                        $mapping = $col['status_map'][$val] ?? ['text' => 'Unknown', 'class' => 'common-badge-info'];
                                    @endphp
                                    <span class="common-badge {{ $mapping['class'] }}">
                                        @if(isset($mapping['icon']))
                                            <i class="{{ $mapping['icon'] }} mr-1"></i>
                                        @endif
                                        {{ $mapping['text'] }}
                                    </span>

                                @elseif($col['type'] === 'download_link')
                                    @php
                                        $fileUrl = data_get($row, $col['field']);
                                        $btnText = $col['text'] ?? 'View File';
                                        $btnClass = $col['btn_class'] ?? 'btn btn-sm btn-outline-danger';
                                        $icon = $col['icon'] ?? 'fa-solid fa-file-pdf';
                                    @endphp
                                    @if($fileUrl)
                                        <a href="{{ asset($fileUrl) }}" target="_blank" class="{{ $btnClass }}">
                                            @if($icon)
                                                <i class="{{ $icon }} mr-1"></i>
                                            @endif
                                            {{ $btnText }}
                                        </a>
                                    @else
                                        <span class="text-muted">No File</span>
                                    @endif

                                @elseif($col['type'] === 'actions')
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                    @foreach($col['buttons'] as $btn)
                                        @php
                                            $btnClass = $btn['class'] ?? '';
                                            $shouldShow = true;

                                            // Check conditional visibility
                                            if (isset($btn['show_if'])) {
                                                $condField = $btn['show_if']['field'];
                                                $condVal = $btn['show_if']['value'];
                                                $op = $btn['show_if']['operator'] ?? '==';
                                                $rowVal = data_get($row, $condField);
                                                
                                                $shouldShow = false;
                                                if (is_array($condVal)) {
                                                    if ($op === 'in' || $op === '==') {
                                                        $shouldShow = in_array($rowVal, $condVal);
                                                    } elseif ($op === 'not_in' || $op === '!=') {
                                                        $shouldShow = !in_array($rowVal, $condVal);
                                                    }
                                                } else {
                                                    if ($op === '!=') {
                                                        $shouldShow = ($rowVal != $condVal);
                                                    } else {
                                                        $shouldShow = ($rowVal == $condVal);
                                                    }
                                                }
                                                
                                                if (!$shouldShow) {
                                                    $btnClass .= ' d-none';
                                                }
                                            }

                                            // Check conditional disabling
                                            $attrs = $btn['attributes'] ?? [];
                                            if (isset($btn['disable_if'])) {
                                                $condField = $btn['disable_if']['field'];
                                                $condVal = $btn['disable_if']['value'];
                                                $op = $btn['disable_if']['operator'] ?? '==';
                                                $rowVal = data_get($row, $condField);
                                                
                                                $shouldDisable = false;
                                                if (is_array($condVal)) {
                                                    if ($op === 'in' || $op === '==') {
                                                        $shouldDisable = in_array($rowVal, $condVal);
                                                    } elseif ($op === 'not_in' || $op === '!=') {
                                                        $shouldDisable = !in_array($rowVal, $condVal);
                                                    }
                                                } else {
                                                    if ($op === '!=') {
                                                        $shouldDisable = ($rowVal != $condVal);
                                                    } else {
                                                        $shouldDisable = ($rowVal == $condVal);
                                                    }
                                                }
                                                
                                                if ($shouldDisable) {
                                                    $attrs['disabled'] = 'disabled';
                                                    $btnClass .= ' disabled';
                                                }
                                            }

                                            $btnType = $btn['btn_type'] ?? 'link'; // link, button, form
                                            $btnIcon = $btn['icon'] ?? '';
                                            $btnText = $btn['text'] ?? '';
                                            $btnTitle = $btn['title'] ?? '';

                                            // Dynamic replacements for href, action, attributes
                                            $btnAttrs = '';
                                            if (isset($btn['onclick'])) {
                                                $attrs['onclick'] = $btn['onclick'];
                                            }

                                            // Dynamic replacement function
                                            $resolver = function($subject) use ($row) {
                                                if ($subject === null || $subject === '') return '';
                                                
                                                // Resolve triple underscore placeholders: ___field___
                                                preg_match_all('/___([a-zA-Z0-9_]+)___/', $subject, $matches);
                                                foreach ($matches[1] as $match) {
                                                    $resolvedVal = data_get($row, $match);
                                                    $subject = str_replace('___' . $match . '___', $resolvedVal, $subject);
                                                }

                                                // Resolve URL-encoded curly braces: %7Bfield%7D
                                                preg_match_all('/%7B([^%]+)%7D/', $subject, $matches);
                                                foreach ($matches[1] as $match) {
                                                    $resolvedVal = data_get($row, $match);
                                                    $subject = str_replace('%7B' . $match . '%7D', $resolvedVal, $subject);
                                                }

                                                // Resolve standard curly braces: {field}
                                                preg_match_all('/\{([^}]+)\}/', $subject, $matches);
                                                foreach ($matches[1] as $match) {
                                                    $resolvedVal = data_get($row, $match);
                                                    $subject = str_replace('{' . $match . '}', $resolvedVal, $subject);
                                                }
                                                return $subject;
                                            };

                                            foreach ($attrs as $key => $val) {
                                                $val = $resolver($val);
                                                $btnAttrs .= ' ' . $key . '="' . htmlspecialchars($val) . '"';
                                            }
                                        @endphp

                                        @if($btnType === 'link')
                                            @php
                                                $href = $resolver($btn['href'] ?? $btn['url'] ?? '#');
                                            @endphp
                                            <a href="{{ $href }}" class="common-table-action-btn {{ $btnClass }}" title="{{ $btnTitle }}" {!! $btnAttrs !!} @if(isset($shouldShow) && !$shouldShow) style="display: none;" @endif>
                                                @if($btnIcon)
                                                    <i class="{{ $btnIcon }}"></i>
                                                @endif
                                                {{ $btnText }}
                                            </a>

                                        @elseif($btnType === 'button')
                                            <button type="button" class="common-table-action-btn {{ $btnClass }}" title="{{ $btnTitle }}" {!! $btnAttrs !!} @if(isset($shouldShow) && !$shouldShow) style="display: none;" @endif>
                                                @if($btnIcon)
                                                    <i class="{{ $btnIcon }}"></i>
                                                @endif
                                                {{ $btnText }}
                                            </button>

                                        @elseif($btnType === 'form')
                                            @php
                                                $actionUrl = $resolver($btn['action'] ?? '');
                                                $formId = $resolver($btn['form_id'] ?? '');
                                                $method = $btn['method'] ?? 'POST';
                                            @endphp
                                            <form id="{{ $formId }}" action="{{ $actionUrl }}" method="{{ $method === 'GET' ? 'GET' : 'POST' }}" class="m-0 d-inline" @if(isset($shouldShow) && !$shouldShow) style="display: none;" @endif>
                                                @csrf
                                                @if($method !== 'POST' && $method !== 'GET')
                                                    @method($method)
                                                @endif
                                                <button type="button" class="common-table-action-btn {{ $btnClass }}" title="{{ $btnTitle }}" {!! $btnAttrs !!} @if(isset($shouldShow) && !$shouldShow) style="display: none;" @endif>
                                                    @if($btnIcon)
                                                        <i class="{{ $btnIcon }}"></i>
                                                    @endif
                                                    {{ $btnText }}
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach
                                    </div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    @php $count++; @endphp
                @endforeach
            </tbody>
        </table>
    </div>

    @if(is_object($data) && method_exists($data, 'links'))
        <div class="d-flex justify-content-between align-items-center px-4 py-3 bg-light border-top flex-wrap" style="gap: 12px;">
            <div class="text-muted" style="font-size: 0.85rem;">
                Showing {{ $data->firstItem() ?? 0 }} to {{ $data->lastItem() ?? 0 }} of {{ $data->total() ?? 0 }} entries
            </div>
            <div class="common-table-pagination">
                @if($data->hasPages())
                    {!! $data->appends(request()->query())->links('pagination::bootstrap-4') !!}
                @else
                    <ul class="pagination mb-0">
                        <li class="page-item disabled" aria-disabled="true" aria-label="Previous">
                            <span class="page-link" aria-hidden="true">&lsaquo;</span>
                        </li>
                        <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                        <li class="page-item disabled" aria-disabled="true" aria-label="Next">
                            <span class="page-link" aria-hidden="true">&rsaquo;</span>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    @endif
</div>

@if($showFilters)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tableId = '{{ $id }}';
        var hasFilters = true;

        function hideOverlay() {
            $('#loadingOverlay-' + tableId).removeClass('active');
        }

        function setupDataTableAndFilters() {
            var $tableEl = $('#' + tableId);
            if (!$tableEl.length) return;

            // Destroy the globally initialized DataTable first if it exists
            if ($.fn.DataTable.isDataTable('#' + tableId)) {
                try {
                    $tableEl.DataTable().destroy();
                } catch(e) {}
            }

            // Re-initialize DataTable with paging and info disabled
            $tableEl.DataTable({
                "paging": false,
                "searching": true,
                "info": false,
                "ordering": true,
                "order": {!! is_array($order) ? json_encode($order) : $order !!},
                "responsive": true,
                dom: "<'d-flex justify-content-between align-items-center flex-wrap'lf>rt",
                language: {
                    search: "",
                    searchPlaceholder: "Search & press Enter..."
                },
                initComplete: function() {
                    hideOverlay();
                }
            });

            // Fallbacks to guarantee dismissal
            $tableEl.on('draw.dt', function() {
                hideOverlay();
            });
            setTimeout(hideOverlay, 1200);

            // Get the wrapper and initialize custom filters
            var $wrapper = $tableEl.closest('.dataTables_wrapper');
            initializeCustomFilters(tableId, $tableEl, $wrapper);
        }

        // Wait until DataTable is initialized
        var tableInitInterval = setInterval(function() {
            var $tableEl = $('#' + tableId);
            if ($tableEl.length && window.jQuery && $.fn.DataTable) {
                clearInterval(tableInitInterval);
                setupDataTableAndFilters();
            }
        }, 100);

        function reloadTableData(urlStr) {
            var $overlay = $('#loadingOverlay-' + tableId);
            $overlay.addClass('active');

            $.ajax({
                url: urlStr,
                type: 'GET',
                success: function(html) {
                    var parser = new DOMParser();
                    var doc = parser.parseFromString(html, 'text/html');

                    var $newWrapper = $(doc).find('#' + tableId).closest('.common-table-wrapper');

                    if ($newWrapper.length) {
                        // Replace wrapper content
                        var $currentWrapper = $('#' + tableId).closest('.common-table-wrapper');
                        $currentWrapper.html($newWrapper.html());

                        // Sync URL state
                        history.pushState(null, '', urlStr);

                        // Sync sidebar filter controls to match the URL parameters
                        var urlParams = new URL(urlStr, window.location.origin).searchParams;
                        
                        var status = urlParams.get('status') || 'all';
                        $('#statusFilter-' + tableId).val(status);

                        var categoryId = urlParams.get('category_id') || 'all';
                        $('#categoryFilter-' + tableId).val(categoryId);

                        var subcategoryId = urlParams.get('subcategory_id') || 'all';
                        $('#subcategoryFilter-' + tableId).val(subcategoryId);

                        var courseId = urlParams.get('course_id') || 'all';
                        $('#courseFilter-' + tableId).val(courseId);

                        var $wCourse = $('#searchableCourseSelect-' + tableId);
                        if ($wCourse.length) {
                            var $matched = $wCourse.find('.searchable-select-item[data-value="' + courseId + '"]');
                            var labelText = $matched.length ? ($matched.attr('data-label') || $matched.find('span').first().text().trim()) : 'All Courses';
                            $wCourse.find('.searchable-select-label').text(labelText).css({
                                'color': (courseId && courseId !== 'all' ? '#0f172a' : '#475569'),
                                'font-weight': (courseId && courseId !== 'all' ? '600' : '400')
                            });
                            $wCourse.find('.searchable-select-item').removeClass('selected').css('background', 'transparent');
                            $wCourse.find('.check-icon').hide();
                            if ($matched.length) {
                                $matched.addClass('selected').css('background', '#eef2ff');
                                $matched.find('.check-icon').show();
                            }
                        }

                        var categoryId = urlParams.get('category_id') || 'all';
                        $('#categoryFilter-' + tableId).val(categoryId);

                        var $wCategory = $('#searchableCategorySelect-' + tableId);
                        if ($wCategory.length) {
                            var $matchedCat = $wCategory.find('.searchable-select-item[data-value="' + categoryId + '"]');
                            var labelCatText = $matchedCat.length ? ($matchedCat.attr('data-label') || $matchedCat.find('span').first().text().trim()) : 'All Categories';
                            $wCategory.find('.searchable-select-label').text(labelCatText).css({
                                'color': (categoryId && categoryId !== 'all' ? '#0f172a' : '#475569'),
                                'font-weight': (categoryId && categoryId !== 'all' ? '600' : '400')
                            });
                            $wCategory.find('.searchable-select-item').removeClass('selected').css('background', 'transparent');
                            $wCategory.find('.check-icon').hide();
                            if ($matchedCat.length) {
                                $matchedCat.addClass('selected').css('background', '#eef2ff');
                                $matchedCat.find('.check-icon').show();
                            }
                        }

                        var startDate = urlParams.get('start_date') || '';
                        $('#startDateFilter-' + tableId).val(startDate);

                        var endDate = urlParams.get('end_date') || '';
                        $('#endDateFilter-' + tableId).val(endDate);

                        // Re-initialize DataTable & custom filters
                        setupDataTableAndFilters();
                    } else {
                        window.location.href = urlStr;
                    }
                },
                error: function() {
                    window.location.href = urlStr;
                }
            });
        }

        // Handle popstate event (back/forward browser buttons)
        window.addEventListener('popstate', function() {
            reloadTableData(window.location.href);
        });

        function initializeCustomFilters(tableId, $tableEl, $wrapper) {
            // Searchable Course Dropdown Interactions
            var $wrapperCourse = $('#searchableCourseSelect-' + tableId);
            var $trigger = $wrapperCourse.find('.searchable-select-trigger');
            var $dropdown = $wrapperCourse.find('.searchable-select-dropdown');
            var $searchInput = $wrapperCourse.find('.searchable-select-search');
            var $chevron = $trigger.find('.fa-chevron-down');

            // Toggle dropdown
            $trigger.off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var isOpen = $dropdown.is(':visible');
                $('.searchable-select-dropdown').hide();
                $('.searchable-select-trigger .fa-chevron-down').css('transform', 'rotate(0deg)');

                if (!isOpen) {
                    $dropdown.show();
                    $chevron.css('transform', 'rotate(180deg)');
                    $searchInput.val('').trigger('input');
                    setTimeout(function() {
                        $searchInput.focus();
                    }, 50);
                }
            });

            // Live search inside dropdown
            $searchInput.off('input').on('input', function() {
                var term = $(this).val().toLowerCase().trim();
                var catId = $('#categoryFilter-' + tableId).val();
                var subId = $('#subcategoryFilter-' + tableId).val();
                var matchCount = 0;

                $dropdown.find('.searchable-select-item').each(function() {
                    var val = String($(this).attr('data-value') !== undefined ? $(this).attr('data-value') : $(this).data('value'));
                    var text = $(this).text().toLowerCase();
                    var itemCat = $(this).attr('data-category-id');
                    var itemSub = $(this).attr('data-subcategory-id');

                    var matchCat = (!catId || catId === 'all' || !itemCat || itemCat === String(catId));
                    var matchSub = (!subId || subId === 'all' || !itemSub || itemSub === String(subId));
                    var matchText = (val === 'all' || text.indexOf(term) !== -1);

                    if (matchCat && matchSub && matchText) {
                        $(this).show();
                        matchCount++;
                    } else {
                        $(this).hide();
                    }
                });

                $dropdown.find('.searchable-select-empty').toggle(matchCount === 0);
            });

            // Prevent dropdown closing when typing or clicking inside search box
            $searchInput.off('click').on('click', function(e) {
                e.stopPropagation();
            });

            // Prevent dropdown closing when clicking inside options container background
            $dropdown.off('click').on('click', function(e) {
                if (!$(e.target).closest('.searchable-select-item').length) {
                    e.stopPropagation();
                }
            });

            // Select an option - attach directly to $dropdown with delegation
            $dropdown.off('click', '.searchable-select-item').on('click', '.searchable-select-item', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var $item = $(this);
                var val = $item.attr('data-value') !== undefined ? $item.attr('data-value') : $item.data('value');
                var label = val === 'all' ? 'All Courses' : ($item.attr('data-label') || $item.find('span').first().text().trim());

                $('#courseFilter-' + tableId).val(val);
                $wrapperCourse.find('.searchable-select-label')
                    .text(label)
                    .css({
                        'color': (val && val !== 'all' ? '#0f172a' : '#475569'),
                        'font-weight': (val && val !== 'all' ? '600' : '400')
                    });

                // Update checkmarks and active states
                $dropdown.find('.searchable-select-item').removeClass('selected').css('background', 'transparent');
                $dropdown.find('.check-icon').hide();
                $item.addClass('selected').css('background', '#eef2ff');
                $item.find('.check-icon').show();

                $dropdown.hide();
                $chevron.css('transform', 'rotate(0deg)');
                updateFilterIconStatus();
            });

            // Close dropdown when clicking outside
            $(document).off('click.searchableSelect_' + tableId).on('click.searchableSelect_' + tableId, function(e) {
                if (!$(e.target).closest('#searchableCourseSelect-' + tableId).length) {
                    $dropdown.hide();
                    $chevron.css('transform', 'rotate(0deg)');
                }
            });

            // Filter courses by category and subcategory hierarchy
            function filterCoursesByHierarchy() {
                var catId = $('#categoryFilter-' + tableId).val();
                var subId = $('#subcategoryFilter-' + tableId).val();
                var $wCourse = $('#searchableCourseSelect-' + tableId);
                if (!$wCourse.length) return;

                var currentCourse = $('#courseFilter-' + tableId).val();
                var courseValid = false;

                $wCourse.find('.searchable-select-item').each(function() {
                    var $item = $(this);
                    var val = String($item.attr('data-value') !== undefined ? $item.attr('data-value') : $item.data('value'));
                    if (val === 'all') {
                        $item.show();
                        if (currentCourse === 'all') courseValid = true;
                        return;
                    }

                    var itemCat = String($item.attr('data-category-id') || '');
                    var itemSub = String($item.attr('data-subcategory-id') || '');

                    var matchCat = (!catId || catId === 'all' || !itemCat || itemCat === String(catId));
                    var matchSub = (!subId || subId === 'all' || !itemSub || itemSub === String(subId));

                    if (matchCat && matchSub) {
                        $item.show();
                        if (val === String(currentCourse)) courseValid = true;
                    } else {
                        $item.hide();
                    }
                });

                if (!courseValid && currentCourse !== 'all') {
                    $('#courseFilter-' + tableId).val('all');
                    $wCourse.find('.searchable-select-label').text('All Courses').css({'color': '#475569', 'font-weight': '400'});
                    $wCourse.find('.searchable-select-item').removeClass('selected').css('background', 'transparent');
                    $wCourse.find('.check-icon').hide();
                    $wCourse.find('.searchable-select-item[data-value="all"]').addClass('selected').css('background', '#eef2ff');
                    $wCourse.find('.searchable-select-item[data-value="all"] .check-icon').show();
                }
            }

            // Category filter change event
            $('#categoryFilter-' + tableId).off('change').on('change', function() {
                var catId = $(this).val();
                var $subSelect = $('#subcategoryFilter-' + tableId);
                if ($subSelect.length) {
                    var currentSub = $subSelect.val();
                    var subFound = false;

                    $subSelect.find('option').each(function() {
                        var $opt = $(this);
                        var optVal = $opt.val();
                        var optCatId = String($opt.attr('data-category-id') || '');

                        if (optVal === 'all' || !catId || catId === 'all' || optCatId === String(catId)) {
                            $opt.show().prop('disabled', false);
                            if (optVal === currentSub) subFound = true;
                        } else {
                            $opt.hide().prop('disabled', true);
                        }
                    });

                    if (!subFound && currentSub !== 'all') {
                        $subSelect.val('all');
                    }
                }
                filterCoursesByHierarchy();
                updateFilterIconStatus();
            });

            // Subcategory filter change event
            $('#subcategoryFilter-' + tableId).off('change').on('change', function() {
                var subId = $(this).val();
                if (subId && subId !== 'all') {
                    var $chosen = $(this).find('option:selected');
                    var parentCat = $chosen.attr('data-category-id');
                    if (parentCat && parentCat !== $('#categoryFilter-' + tableId).val()) {
                        $('#categoryFilter-' + tableId).val(parentCat);
                        var $subSelect = $('#subcategoryFilter-' + tableId);
                        $subSelect.find('option').each(function() {
                            var $opt = $(this);
                            var optVal = $opt.val();
                            var optCatId = String($opt.attr('data-category-id') || '');
                            if (optVal === 'all' || optCatId === String(parentCat)) {
                                $opt.show().prop('disabled', false);
                            } else {
                                $opt.hide().prop('disabled', true);
                            }
                        });
                        $subSelect.val(subId);
                    }
                }
                filterCoursesByHierarchy();
                updateFilterIconStatus();
            });

            // Initial hierarchy sync on drawer setup
            (function() {
                var initialCat = $('#categoryFilter-' + tableId).val();
                if (initialCat && initialCat !== 'all') {
                    var $subSelect = $('#subcategoryFilter-' + tableId);
                    if ($subSelect.length) {
                        $subSelect.find('option').each(function() {
                            var $opt = $(this);
                            var optVal = $opt.val();
                            var optCatId = String($opt.attr('data-category-id') || '');
                            if (optVal === 'all' || optCatId === String(initialCat)) {
                                $opt.show().prop('disabled', false);
                            } else {
                                $opt.hide().prop('disabled', true);
                            }
                        });
                    }
                }
                filterCoursesByHierarchy();
            })();

            function updateFilterIconStatus() {
                var urlParams = new URL(window.location.href).searchParams;
                var statusParam = urlParams.get('status');
                var categoryParam = urlParams.get('category_id');
                var subcategoryParam = urlParams.get('subcategory_id');
                var courseParam = urlParams.get('course_id');
                var categoryParam = urlParams.get('category_id');
                var startParam = urlParams.get('start_date');
                var endParam = urlParams.get('end_date');

                var statusVal = $('#statusFilter-' + tableId).val();
                var categoryVal = $('#categoryFilter-' + tableId).val();
                var subcategoryVal = $('#subcategoryFilter-' + tableId).val();
                var courseVal = $('#courseFilter-' + tableId).val();
                var categoryVal = $('#categoryFilter-' + tableId).val();
                var startVal = $('#startDateFilter-' + tableId).val();
                var endVal = $('#endDateFilter-' + tableId).val();

                // Check if any filters are applied
                var hasActiveFilters = (statusParam && statusParam !== 'all') || 
                                       (categoryParam && categoryParam !== 'all') || 
                                       (subcategoryParam && subcategoryParam !== 'all') || 
                                       (courseParam && courseParam !== 'all') || 
                                       (categoryParam && categoryParam !== 'all') || 
                                       Boolean(startParam) || 
                                       Boolean(endParam) ||
                                       (statusVal && statusVal !== 'all') ||
                                       (categoryVal && categoryVal !== 'all') ||
                                       (subcategoryVal && subcategoryVal !== 'all') ||
                                       (courseVal && courseVal !== 'all') ||
                                       (categoryVal && categoryVal !== 'all') ||
                                       Boolean(startVal) ||
                                       Boolean(endVal);

                var $btn = $('#toggleFilterBtn-' + tableId);
                var $icon = $btn.find('i');
                var $quickResetBtn = $('#quickResetBtn-' + tableId);

                if (hasActiveFilters) {
                    $btn.css({ 'border-color': '#22c55e', 'color': '#16a34a', 'background': '#f0fdf4' });
                    $icon.css('color', '#16a34a');
                    $quickResetBtn.css('display', 'inline-flex');
                } else {
                    $btn.css({ 'border-color': '#cbd5e1', 'color': '#475569', 'background': '#fff' });
                    $icon.css('color', '#475569');
                    $quickResetBtn.hide();
                }
            }

            // Append Page Size Selector on the left side of the table controls header
            var $headerWrapper = $wrapper.find('.dataTables_filter').parent();
            if ($headerWrapper.length) {
                // Style the parent header wrapper using flexbox to split left/right
                $headerWrapper.css({
                    'display': 'flex',
                    'justify-content': 'space-between',
                    'align-items': 'center',
                    'width': '100%',
                    'flex-wrap': 'wrap',
                    'gap': '10px',
                    'margin-bottom': '15px'
                });

                if (!$('#perPageSelect-' + tableId).length) {
                    var currentPerPage = new URLSearchParams(window.location.search).get('per_page') || '10';

                    var perPageHtml = '<div class="dataTables_length" id="perPageWrapper-' + tableId + '" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.875rem; color: #475569; font-weight: 500;">' +
                        'Show ' +
                        '<select id="perPageSelect-' + tableId + '" class="custom-select custom-select-sm form-control form-control-sm table-per-page-select" style="width: auto; cursor: pointer;">' +
                        '<option value="10"' + (currentPerPage === '10' ? ' selected' : '') + '>10</option>' +
                        '<option value="25"' + (currentPerPage === '25' ? ' selected' : '') + '>25</option>' +
                        '<option value="50"' + (currentPerPage === '50' ? ' selected' : '') + '>50</option>' +
                        '<option value="100"' + (currentPerPage === '100' ? ' selected' : '') + '>100</option>' +
                        '</select>' +
                        ' rows' +
                        '</div>';

                    $headerWrapper.prepend(perPageHtml);

                    $(document).off('change', '#perPageSelect-' + tableId).on('change', '#perPageSelect-' + tableId, function() {
                        var perPageVal = $(this).val();
                        var url = new URL(window.location.href);
                        url.searchParams.set('per_page', perPageVal);
                        url.searchParams.delete('page'); // Reset to page 1
                        reloadTableData(url.toString());
                    });
                }
            }

            // Append Toggle Filter Button next to search input of this table wrapper
            var searchInput = $wrapper.find('.dataTables_filter input');
            if (searchInput.length) {
                searchInput.off();

                var currentSearch = new URLSearchParams(window.location.search).get('search') || '';
                if (currentSearch) {
                    searchInput.val(currentSearch);
                }

                searchInput.on('keydown', function(e) {
                    if (e.which === 13) { // Enter key
                        e.preventDefault();
                        var searchVal = $(this).val();
                        var url = new URL(window.location.href);
                        if (searchVal) {
                            url.searchParams.set('search', searchVal);
                        } else {
                            url.searchParams.delete('search');
                        }
                        url.searchParams.delete('page'); // Reset to page 1
                        reloadTableData(url.toString());
                    }
                });

                searchInput.on('search', function() {
                    if ($(this).val() === '') {
                        var url = new URL(window.location.href);
                        url.searchParams.delete('search');
                        url.searchParams.delete('page');
                        reloadTableData(url.toString());
                    }
                });

                if (!$('#toggleFilterBtn-' + tableId).length) {
                    $wrapper.find('.dataTables_filter').css({
                        'display': 'inline-flex',
                        'align-items': 'center',
                        'gap': '16px',
                        'margin-bottom': '10px'
                    });

                    // Filter button
                    $('<button type="button" id="toggleFilterBtn-' + tableId + '" class="btn d-flex align-items-center" title="Filters" style="height: 38px; border-radius: 6px; padding: 0 14px; font-size: 0.875rem; font-weight: 500; gap: 6px; border: 1px solid #cbd5e1; color: #475569; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-left: 8px;"><span>Filter</span> <i class="fa-solid fa-filter" style="font-size: 0.8rem;"></i></button>').insertAfter(searchInput);

                    // Reset button beside filter (shown when filter is applied)
                    $('<button type="button" id="quickResetBtn-' + tableId + '" class="btn table-quick-reset-btn" title="Reset Filters" style="display: none;"><i class="fa-solid fa-arrows-rotate"></i> <span>Reset</span></button>').insertAfter('#toggleFilterBtn-' + tableId);

                    // Download dropdown
                    var downloadDropdown =
                        '<div class="dropdown" id="downloadDropdown-' + tableId + '" style="display:inline-block; margin-left: 8px;">' +
                            '<button type="button" class="btn d-flex align-items-center" title="Export" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' +
                            ' style="height: 38px; border-radius: 6px; padding: 0 14px; font-size: 0.875rem; font-weight: 500; gap: 6px; border: 1px solid #cbd5e1; color: #475569; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">' +
                                '<span>Download</span> <i class="fa-solid fa-download" style="font-size: 0.8rem;"></i>' +
                            '</button>' +
                            '<div class="dropdown-menu dropdown-menu-right shadow-sm" style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 6px; min-width: 155px; margin-top: 4px;">' +
                                '<a class="dropdown-item rounded px-3 py-2 d-flex align-items-center gap-2" href="#" id="exportCsv-' + tableId + '" style="font-size:0.875rem; color:#334155; font-weight:500; gap:8px;">' +
                                    '<i class="fa-solid fa-file-csv" style="color:#16a34a; width:16px;"></i> CSV' +
                                '</a>' +
                                '<a class="dropdown-item rounded px-3 py-2 d-flex align-items-center gap-2" href="#" id="exportExcel-' + tableId + '" style="font-size:0.875rem; color:#334155; font-weight:500; gap:8px;">' +
                                    '<i class="fa-solid fa-file-excel" style="color:#15803d; width:16px;"></i> Excel' +
                                '</a>' +
                                '<div class="dropdown-divider" style="margin: 4px 0;"></div>' +
                                '<a class="dropdown-item rounded px-3 py-2 d-flex align-items-center gap-2" href="#" id="exportPrint-' + tableId + '" style="font-size:0.875rem; color:#334155; font-weight:500; gap:8px;">' +
                                    '<i class="fa-solid fa-print" style="color:#6366f1; width:16px;"></i> Print' +
                                '</a>' +
                            '</div>' +
                        '</div>';

                    $(downloadDropdown).insertAfter('#quickResetBtn-' + tableId);
                }
                updateFilterIconStatus();
            }

            // Quick Reset button click beside filter icon
            $(document).off('click', '#quickResetBtn-' + tableId).on('click', '#quickResetBtn-' + tableId, function() {
                $('#resetFilters-' + tableId).trigger('click');
            });

            // Slide in filter section
            $(document).off('click', '#toggleFilterBtn-' + tableId).on('click', '#toggleFilterBtn-' + tableId, function() {
                $('#overlay-' + tableId).show().animate({opacity: 1}, 200);
                $('#drawer-' + tableId).addClass('active');
            });

            // Slide out filter section function
            function closeFilterDrawer() {
                $('#overlay-' + tableId).animate({opacity: 0}, 200, function() {
                    $(this).hide();
                });
                $('#drawer-' + tableId).removeClass('active');
            }

            // Close on overlay or close button click
            $(document).off('click', '#closeFilters-' + tableId + ', #overlay-' + tableId).on('click', '#closeFilters-' + tableId + ', #overlay-' + tableId, function() {
                closeFilterDrawer();
            });

            // Bind filter inputs to AJAX reloads with query params
            $('#applyFilters-' + tableId).off('click').on('click', function() {
                var status = $('#statusFilter-' + tableId).val();
                var categoryId = $('#categoryFilter-' + tableId).val();
                var subcategoryId = $('#subcategoryFilter-' + tableId).val();
                var courseId = $('#courseFilter-' + tableId).val();
                var categoryId = $('#categoryFilter-' + tableId).val();
                var startDate = $('#startDateFilter-' + tableId).val();
                var endDate = $('#endDateFilter-' + tableId).val();
                
                closeFilterDrawer();

                var url = new URL(window.location.href);
                if (status && status !== 'all') {
                    url.searchParams.set('status', status);
                } else {
                    url.searchParams.delete('status');
                }

                if (categoryId && categoryId !== 'all') {
                    url.searchParams.set('category_id', categoryId);
                } else {
                    url.searchParams.delete('category_id');
                }

                if (subcategoryId && subcategoryId !== 'all') {
                    url.searchParams.set('subcategory_id', subcategoryId);
                } else {
                    url.searchParams.delete('subcategory_id');
                }

                if (courseId && courseId !== 'all') {
                    url.searchParams.set('course_id', courseId);
                } else {
                    url.searchParams.delete('course_id');
                }

                if (categoryId && categoryId !== 'all') {
                    url.searchParams.set('category_id', categoryId);
                } else {
                    url.searchParams.delete('category_id');
                }
                
                if (startDate) {
                    url.searchParams.set('start_date', startDate);
                } else {
                    url.searchParams.delete('start_date');
                }
                
                if (endDate) {
                    url.searchParams.set('end_date', endDate);
                } else {
                    url.searchParams.delete('end_date');
                }
                
                url.searchParams.delete('page'); // reset to first page on new query
                reloadTableData(url.toString());
            });

            $('#resetFilters-' + tableId).off('click').on('click', function() {
                closeFilterDrawer();

                $('#categoryFilter-' + tableId).val('all');
                var $subSelect = $('#subcategoryFilter-' + tableId);
                if ($subSelect.length) {
                    $subSelect.val('all');
                    $subSelect.find('option').show().prop('disabled', false);
                }

                var $wrapperCourse = $('#searchableCourseSelect-' + tableId);
                if ($wrapperCourse.length) {
                    $('#courseFilter-' + tableId).val('all');
                    $wrapperCourse.find('.searchable-select-label').text('All Courses').css({'color': '#475569', 'font-weight': '400'});
                    $wrapperCourse.find('.searchable-select-item').removeClass('selected').css('background', 'transparent').show();
                    $wrapperCourse.find('.check-icon').hide();
                    $wrapperCourse.find('.searchable-select-item[data-value="all"]').addClass('selected').css('background', '#eef2ff');
                    $wrapperCourse.find('.searchable-select-item[data-value="all"] .check-icon').show();
                    $wrapperCourse.find('.searchable-select-search').val('');
                    $wrapperCourse.find('.searchable-select-empty').hide();
                    $wrapperCourse.find('.searchable-select-dropdown').hide();
                }

                $('#statusFilter-' + tableId).val('all');
                $('#startDateFilter-' + tableId).val('');
                $('#endDateFilter-' + tableId).val('');

                var url = new URL(window.location.href);
                url.searchParams.delete('status');
                url.searchParams.delete('category_id');
                url.searchParams.delete('subcategory_id');
                url.searchParams.delete('course_id');
                url.searchParams.delete('category_id');
                url.searchParams.delete('start_date');
                url.searchParams.delete('end_date');
                url.searchParams.delete('search');
                url.searchParams.delete('page');
                reloadTableData(url.toString());
            });

            // Bind pagination links to AJAX loads
            var $myWrapper = $('#' + tableId).closest('.common-table-wrapper');
            $myWrapper.off('click', '.common-table-pagination a').on('click', '.common-table-pagination a', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                if (url) {
                    reloadTableData(url);
                }
            });

            // ── Export Handlers ──────────────────────────────────────────────
            function buildExportUrl(format) {
                var url = new URL(window.location.href);
                url.searchParams.set('export', format);
                // Remove pagination – export should return all matching rows
                url.searchParams.delete('page');
                return url.toString();
            }

            // Guaranteed toggle for Download dropdown button
            $(document).off('click', '#downloadDropdown-' + tableId + ' button').on('click', '#downloadDropdown-' + tableId + ' button', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var $menu = $(this).next('.dropdown-menu');
                $('.dropdown-menu').not($menu).removeClass('show');
                $menu.toggleClass('show');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#downloadDropdown-' + tableId).length) {
                    $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                }
            });

            $(document).off('click', '#exportCsv-' + tableId).on('click', '#exportCsv-' + tableId, function(e) {
                e.preventDefault();
                $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                window.location.href = buildExportUrl('csv');
            });

            $(document).off('click', '#exportExcel-' + tableId).on('click', '#exportExcel-' + tableId, function(e) {
                e.preventDefault();
                $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                window.location.href = buildExportUrl('excel');
            });

            $(document).off('click', '#exportPrint-' + tableId).on('click', '#exportPrint-' + tableId, function(e) {
                e.preventDefault();
                $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                // Build a clean printable view of the current table without Action column
                var $tbl = $('#' + tableId);
                var actionColIdx = -1;
                var headers = [];

                $tbl.find('thead th').each(function(idx) {
                    var text = $(this).text().trim();
                    if (text.toLowerCase() === 'action' || text.toLowerCase() === 'actions') {
                        actionColIdx = idx;
                    } else {
                        headers.push('<th style="background:#6366f1;color:#fff;padding:8px 12px;text-align:left;">' + text + '</th>');
                    }
                });

                var rows = [];
                $tbl.find('tbody tr:not(.child)').each(function() {
                    var cells = [];
                    $(this).find('td').each(function(idx) {
                        if (idx !== actionColIdx) {
                            cells.push('<td style="padding:8px 12px;border-bottom:1px solid #e2e8f0;">' + $(this).text().trim() + '</td>');
                        }
                    });
                    if (cells.length) {
                        rows.push('<tr>' + cells.join('') + '</tr>');
                    }
                });
                var printHtml = '<!DOCTYPE html><html><head><title>Print</title><style>body{font-family:sans-serif;margin:24px;color:#1e293b;}table{width:100%;border-collapse:collapse;font-size:13px;}tr:nth-child(even){background:#f8fafc;}</style></head><body>' +
                    '<table><thead><tr>' + headers.join('') + '</tr></thead><tbody>' + rows.join('') + '</tbody></table></body></html>';
                var printWin = window.open('', '_blank', 'width=900,height=600');
                printWin.document.write(printHtml);
                printWin.document.close();
                printWin.focus();
                printWin.print();
                printWin.close();
            });

            // ── Row click to expand/collapse details when table is collapsed ──
            $(document).off('click', '#' + tableId + ' tbody tr:not(.child)').on('click', '#' + tableId + ' tbody tr:not(.child)', function(e) {
                if ($(e.target).closest('a, button, select, input, textarea, form, label, .common-table-action-btn, .lead-status-select').length) {
                    return;
                }
                var $firstCell = $(this).children('td').first();
                if ($(e.target).is($firstCell) || $(e.target).closest('.dtr-control').length) {
                    return;
                }
                if ($tableEl.hasClass('collapsed') || $(this).hasClass('parent') || $firstCell.hasClass('dtr-control')) {
                    $firstCell.trigger('click');
                }
            });
        }
    });
</script>
@endif
{{-- // for all table  --}}
@if(!$showFilters)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tableId = '{{ $id }}';

        function hideOverlay() {
            $('#loadingOverlay-' + tableId).removeClass('active');
        }

        // ── AJAX reload (same engine as showFilters tables) ───────────────────
        function reloadTableData(urlStr) {
            var $overlay = $('#loadingOverlay-' + tableId);
            $overlay.addClass('active');

            $.ajax({
                url: urlStr,
                type: 'GET',
                success: function(html) {
                    var parser = new DOMParser();
                    var doc    = parser.parseFromString(html, 'text/html');

                    var $newWrapper    = $(doc).find('#' + tableId).closest('.common-table-wrapper');

                    if ($newWrapper.length) {
                        var $currentWrapper = $('#' + tableId).closest('.common-table-wrapper');
                        $currentWrapper.html($newWrapper.html());

                        history.pushState(null, '', urlStr);
                        setupBaseControls();
                    } else {
                        window.location.href = urlStr;
                    }
                },
                error: function() { window.location.href = urlStr; }
            });
        }

        window.addEventListener('popstate', function() {
            reloadTableData(window.location.href);
        });

        var $myWrapper = $('#' + tableId).closest('.common-table-wrapper');
        $myWrapper.off('click', '.common-table-pagination a').on('click', '.common-table-pagination a', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            if (url) reloadTableData(url);
        });

        function setupBaseControls() {
            var $tableEl = $('#' + tableId);
            if (!$tableEl.length) return;

            // Re-initialize DataTable (destroyed by AJAX DOM replacement)
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#' + tableId)) {
                try { $tableEl.DataTable().destroy(); } catch(e) {}
            }
            if ($.fn.DataTable) {
                $tableEl.DataTable({
                    paging: false,
                    searching: true,   // keep the input, we control it
                    info: false,
                    ordering: true,
                    order: {!! is_array($order) ? json_encode($order) : $order !!},
                    responsive: true,
                    dom: "<'d-flex justify-content-between align-items-center flex-wrap'lf>rt",
                    language: { search: '', searchPlaceholder: 'Search & press Enter...' },
                    initComplete: function() {
                        hideOverlay();
                    }
                });
            }

            // Fallbacks to guarantee dismissal
            $tableEl.on('draw.dt', function() {
                hideOverlay();
            });
            setTimeout(hideOverlay, 1200);

            var $wrapper = $tableEl.closest('.dataTables_wrapper');
            if (!$wrapper.length) return;

            // ── Hide native DataTable duplicates ─────────────────────────────
            $wrapper.find('.dataTables_length:not([id^="perPageWrapper"])').hide();
            $wrapper.find('.dt-buttons, .dataTables_buttons_info').hide();

            // ── Header flex wrapper ──────────────────────────────────────────
            var $headerWrapper = $wrapper.find('.dataTables_filter').parent();
            if ($headerWrapper.length) {
                $headerWrapper.css({
                    'display': 'flex',
                    'justify-content': 'space-between',
                    'align-items': 'center',
                    'width': '100%',
                    'flex-wrap': 'wrap',
                    'gap': '10px',
                    'margin-bottom': '15px'
                });
            }

            // ── Show rows selector (left) ────────────────────────────────────
            if (!$('#perPageSelect-' + tableId).length) {
                var currentPerPage = new URLSearchParams(window.location.search).get('per_page') || '10';

                var perPageHtml =
                    '<div class="dataTables_length" id="perPageWrapper-' + tableId + '" style="display:inline-flex;align-items:center;gap:6px;font-size:0.875rem;color:#475569;font-weight:500;">' +
                    'Show ' +
                    '<select id="perPageSelect-' + tableId + '" class="custom-select custom-select-sm form-control form-control-sm table-per-page-select" style="width:auto;cursor:pointer;">' +
                    '<option value="10"' + (currentPerPage === '10' ? ' selected' : '') + '>10</option>' +
                    '<option value="25"' + (currentPerPage === '25' ? ' selected' : '') + '>25</option>' +
                    '<option value="50"' + (currentPerPage === '50' ? ' selected' : '') + '>50</option>' +
                    '<option value="100"' + (currentPerPage === '100' ? ' selected' : '') + '>100</option>' +
                    '</select>' +
                    ' rows' +
                    '</div>';

                if ($headerWrapper && $headerWrapper.length) $headerWrapper.prepend(perPageHtml);

                $(document).off('change', '#perPageSelect-' + tableId).on('change', '#perPageSelect-' + tableId, function() {
                    var url = new URL(window.location.href);
                    url.searchParams.set('per_page', $(this).val());
                    url.searchParams.delete('page');
                    reloadTableData(url.toString());
                });
            }

            // ── Styled search + download dropdown (right) ────────────────────
            var searchInput = $wrapper.find('.dataTables_filter input');
            if (searchInput.length) {
                // Kill DataTable's own keyup so it doesn't do client-side filtering
                searchInput.off('keyup.DT input.DT').off('keyup input');

                searchInput.off('keydown.base');

                var currentSearch = new URLSearchParams(window.location.search).get('search') || '';
                if (currentSearch) searchInput.val(currentSearch);

                searchInput.attr('placeholder', 'Search & press Enter...');
                searchInput.css({ 'height': '38px', 'border-radius': '8px', 'border': '1px solid #cbd5e1', 'padding': '0 14px', 'font-size': '0.875rem', 'min-width': '220px', 'box-shadow': '0 1px 2px rgba(0,0,0,0.05)' });

                searchInput.on('keydown.base', function(e) {
                    if (e.which === 13) {
                        e.preventDefault();
                        var url = new URL(window.location.href);
                        var val = $(this).val();
                        if (val) { url.searchParams.set('search', val); }
                        else { url.searchParams.delete('search'); }
                        url.searchParams.delete('page');
                        reloadTableData(url.toString());
                    }
                });

                searchInput.on('search', function() {
                    if ($(this).val() === '') {
                        var url = new URL(window.location.href);
                        url.searchParams.delete('search');
                        url.searchParams.delete('page');
                        reloadTableData(url.toString());
                    }
                });

                $wrapper.find('.dataTables_filter').css({ 'display': 'inline-flex', 'align-items': 'center', 'gap': '16px' });

                if (!$('#downloadDropdown-' + tableId).length) {
                    var dd =
                        '<div class="dropdown" id="downloadDropdown-' + tableId + '" style="display:inline-block;margin-left:8px;">' +
                            '<button type="button" class="btn d-flex align-items-center" title="Export" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' +
                            ' style="height:38px;border-radius:6px;padding:0 14px;font-size:0.875rem;font-weight:500;gap:6px;border:1px solid #cbd5e1;color:#475569;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,0.05);">' +
                                '<span>Download</span> <i class="fa-solid fa-download" style="font-size:0.8rem;"></i>' +
                            '</button>' +
                            '<div class="dropdown-menu dropdown-menu-right shadow-sm" style="border-radius:10px;border:1px solid #e2e8f0;padding:6px;min-width:155px;margin-top:4px;">' +
                                '<a class="dropdown-item rounded px-3 py-2 d-flex align-items-center" href="#" id="exportCsv-' + tableId + '" style="font-size:0.875rem;color:#334155;font-weight:500;gap:8px;"><i class="fa-solid fa-file-csv" style="color:#16a34a;width:16px;"></i> CSV</a>' +
                                '<a class="dropdown-item rounded px-3 py-2 d-flex align-items-center" href="#" id="exportExcel-' + tableId + '" style="font-size:0.875rem;color:#334155;font-weight:500;gap:8px;"><i class="fa-solid fa-file-excel" style="color:#15803d;width:16px;"></i> Excel</a>' +
                                '<div class="dropdown-divider" style="margin:4px 0;"></div>' +
                                '<a class="dropdown-item rounded px-3 py-2 d-flex align-items-center" href="#" id="exportPrint-' + tableId + '" style="font-size:0.875rem;color:#334155;font-weight:500;gap:8px;"><i class="fa-solid fa-print" style="color:#6366f1;width:16px;"></i> Print</a>' +
                            '</div>' +
                        '</div>';
                    $(dd).insertAfter(searchInput);
                }
            }

            // ── Export handlers ──────────────────────────────────────────────
            function buildExportUrl(format) {
                var url = new URL(window.location.href);
                url.searchParams.set('export', format);
                url.searchParams.delete('page');
                return url.toString();
            }

            // Guaranteed toggle for Download dropdown button
            $(document).off('click', '#downloadDropdown-' + tableId + ' button').on('click', '#downloadDropdown-' + tableId + ' button', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var $menu = $(this).next('.dropdown-menu');
                $('.dropdown-menu').not($menu).removeClass('show');
                $menu.toggleClass('show');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#downloadDropdown-' + tableId).length) {
                    $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                }
            });

            $(document).off('click', '#exportCsv-' + tableId).on('click', '#exportCsv-' + tableId, function(e) {
                e.preventDefault();
                $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                window.location.href = buildExportUrl('csv');
            });
            $(document).off('click', '#exportExcel-' + tableId).on('click', '#exportExcel-' + tableId, function(e) {
                e.preventDefault();
                $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                window.location.href = buildExportUrl('excel');
            });
            $(document).off('click', '#exportPrint-' + tableId).on('click', '#exportPrint-' + tableId, function(e) {
                e.preventDefault();
                $('#downloadDropdown-' + tableId + ' .dropdown-menu').removeClass('show');
                var $tbl = $('#' + tableId);
                var actionColIdx = -1;
                var headers = [];

                $tbl.find('thead th').each(function(idx) {
                    var text = $(this).text().trim();
                    if (text.toLowerCase() === 'action' || text.toLowerCase() === 'actions') {
                        actionColIdx = idx;
                    } else {
                        headers.push('<th style="background:#6366f1;color:#fff;padding:8px 12px;text-align:left;">' + text + '</th>');
                    }
                });

                var rows = [];
                $tbl.find('tbody tr:not(.child)').each(function() {
                    var cells = [];
                    $(this).find('td').each(function(idx) {
                        if (idx !== actionColIdx) {
                            cells.push('<td style="padding:8px 12px;border-bottom:1px solid #e2e8f0;">' + $(this).text().trim() + '</td>');
                        }
                    });
                    if (cells.length) {
                        rows.push('<tr>' + cells.join('') + '</tr>');
                    }
                });
                var printHtml = '<!DOCTYPE html><html><head><title>Print</title><style>body{font-family:sans-serif;margin:24px;color:#1e293b;}table{width:100%;border-collapse:collapse;font-size:13px;}tr:nth-child(even){background:#f8fafc;}</style></head><body><table><thead><tr>' + headers.join('') + '</tr></thead><tbody>' + rows.join('') + '</tbody></table></body></html>';
                var printWin = window.open('', '_blank', 'width=900,height=600');
                printWin.document.write(printHtml);
                printWin.document.close();
                printWin.focus();
                printWin.print();
                printWin.close();
            });

            // ── Row click to expand/collapse details when table is collapsed ──
            $(document).off('click', '#' + tableId + ' tbody tr:not(.child)').on('click', '#' + tableId + ' tbody tr:not(.child)', function(e) {
                if ($(e.target).closest('a, button, select, input, textarea, form, label, .common-table-action-btn, .lead-status-select').length) {
                    return;
                }
                var $firstCell = $(this).children('td').first();
                if ($(e.target).is($firstCell) || $(e.target).closest('.dtr-control').length) {
                    return;
                }
                if ($tableEl.hasClass('collapsed') || $(this).hasClass('parent') || $firstCell.hasClass('dtr-control')) {
                    $firstCell.trigger('click');
                }
            });
        }

        // Poll until DataTable has initialised
        var interval = setInterval(function() {
            var $tableEl = $('#' + tableId);
            if ($tableEl.length && window.jQuery && $.fn.DataTable) {
                clearInterval(interval);
                setupBaseControls();
            }
        }, 100);
    });
</script>
@endif


