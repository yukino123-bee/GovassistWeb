@extends('layouts.facilitator')

@section('title', 'Process Application - GovAssist')

@section('page_title', 'Process Assistance Application')

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">

    <!-- Top Action & Navigation Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('facilitator.applications') }}" class="w-fit text-xs font-bold text-slate-600 hover:text-red-700 flex items-center space-x-1.5 border border-slate-200 px-3.5 py-2 bg-white rounded-md hover:bg-slate-50 transition-all shadow-3xs">
            <svg class="w-4 h-4 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Back to Applications</span>
        </a>

        <div class="flex items-center space-x-2">
            @if($checklist->status === 'pending')
                <span class="px-3 py-1 bg-amber-50 text-amber-700 text-xs font-extrabold rounded-full border border-amber-200 uppercase tracking-wider">Pending Review</span>
            @elseif($checklist->status === 'approved')
                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-extrabold rounded-full border border-emerald-200 uppercase tracking-wider">Approved</span>
            @else
                <span class="px-3 py-1 bg-rose-50 text-rose-700 text-xs font-extrabold rounded-full border border-rose-200 uppercase tracking-wider">Rejected</span>
            @endif

            @if($checklist->application_type)
                <span class="px-3 py-1 text-xs font-extrabold uppercase tracking-wider rounded-full border {{ $checklist->application_type === 'renewal' ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-blue-50 text-blue-700 border-blue-200' }}">
                    {{ ucfirst($checklist->application_type) }} Application
                </span>
            @endif
        </div>
    </div>

    <!-- 1. Application Program Header Card -->
    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-[10px] font-bold text-red-700 uppercase tracking-widest block mb-1">Official Assistance Application</span>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-850 tracking-tight">{{ $checklist->service->name_en ?? 'N/A' }}</h1>
                <p class="text-xs text-slate-400 mt-1 font-semibold">{{ $checklist->service->name_ceb ?? '' }}</p>
            </div>
            <div class="text-xs text-slate-500 bg-slate-50 border border-slate-200 p-3 rounded-md flex items-center space-x-3 self-start md:self-auto">
                <div>
                    <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Submitted On</span>
                    <span class="font-bold text-slate-700">{{ $checklist->created_at->format('F d, Y h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Resident Profile Details Card -->
    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 shadow-sm space-y-4">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider flex items-center">
                <span class="w-2.5 h-2.5 bg-red-700 mr-2 block"></span>
                Resident Profile Details
            </h3>
            <a href="{{ route('facilitator.users.show', $checklist->user) }}" class="text-xs font-bold text-red-700 hover:text-red-800 uppercase tracking-wider">
                Full Profile &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3.5 text-xs">
            <!-- Full Name -->
            <div class="border border-slate-200 bg-slate-50/60 p-3.5 rounded-md">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Full Name</span>
                <span class="font-bold text-slate-850 text-sm mt-0.5 block">{{ $checklist->user->name }}</span>
            </div>

            <!-- Email -->
            <div class="border border-slate-200 bg-slate-50/60 p-3.5 rounded-md">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Email Address</span>
                <span class="font-mono text-slate-700 mt-0.5 block truncate" title="{{ $checklist->user->email }}">{{ $checklist->user->email }}</span>
            </div>

            <!-- Contact -->
            <div class="border border-slate-200 bg-slate-50/60 p-3.5 rounded-md">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Contact Number</span>
                <span class="font-bold text-slate-800 mt-0.5 block">{{ $checklist->user->contact_number ?? 'Not provided' }}</span>
            </div>

            <!-- Civil Status -->
            <div class="border border-slate-200 bg-slate-50/60 p-3.5 rounded-md">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Civil Status</span>
                <span class="font-bold text-slate-800 mt-0.5 block capitalize">{{ $checklist->user->civil_status ?? 'Not provided' }}</span>
            </div>

            <!-- Complete Address -->
            <div class="sm:col-span-2 border border-slate-200 bg-slate-50/60 p-3.5 rounded-md">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Complete Address</span>
                <span class="font-bold text-slate-800 mt-0.5 block">{{ $checklist->user->address ?? 'Not provided' }}</span>
            </div>

            <!-- Date of Birth -->
            <div class="border border-slate-200 bg-slate-50/60 p-3.5 rounded-md">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Date of Birth</span>
                <span class="font-bold text-slate-800 mt-0.5 block">{{ $checklist->user->dob ? \Carbon\Carbon::parse($checklist->user->dob)->format('F d, Y') : 'Not provided' }}</span>
            </div>

            <!-- Government ID -->
            <div class="border border-slate-200 bg-slate-50/60 p-3.5 rounded-md flex flex-col justify-between">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Valid ID Status</span>
                @if($checklist->user->valid_id_path)
                    <a href="{{ route('facilitator.users.valid_id', $checklist->user) }}" target="_blank" class="mt-1 px-3 py-1.5 bg-red-50 text-red-700 text-xs font-extrabold uppercase tracking-wider border border-red-200 rounded-md hover:bg-red-700 hover:text-white transition-all text-center">
                        View Valid ID &rarr;
                    </a>
                @else
                    <span class="text-rose-600 font-extrabold block mt-1">Not Uploaded</span>
                @endif
            </div>
        </div>
    </div>

    <!-- 3. Submitted Checklist Documents Verification Card -->
    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 shadow-sm space-y-4">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider flex items-center">
                <span class="w-2.5 h-2.5 bg-red-700 mr-2 block"></span>
                Submitted Checklist Documents
            </h3>
            <span class="text-xs font-extrabold text-slate-500 bg-slate-100 border border-slate-200 px-3 py-1 rounded-md">
                {{ $uploadedDocs->count() }} / {{ $requirements->count() }} Uploaded
            </span>
        </div>

        <form action="{{ route('facilitator.checklist_items.batch_update', $checklist->id) }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($uploadedDocs as $doc)
                    <div class="p-4 bg-slate-50/60 border border-slate-200 rounded-lg flex flex-col justify-between space-y-3.5 hover:border-slate-300 transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider leading-snug">{{ $doc->requirement->name_en }}</h4>
                                <span class="text-[10px] text-slate-400 block mt-0.5 font-semibold">{{ $doc->requirement->name_ceb }}</span>
                            </div>
                            
                            <!-- Document Status Badge -->
                            @if($doc->status === 'pending')
                                <span id="item-status-pill-{{ $doc->id }}" class="px-2.5 py-0.5 bg-amber-50 text-amber-700 text-xs font-extrabold rounded-full border border-amber-200 uppercase tracking-wider whitespace-nowrap">Pending</span>
                            @elseif($doc->status === 'approved')
                                <span id="item-status-pill-{{ $doc->id }}" class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-extrabold rounded-full border border-emerald-200 uppercase tracking-wider whitespace-nowrap">Approved</span>
                            @else
                                <span id="item-status-pill-{{ $doc->id }}" class="px-2.5 py-0.5 bg-rose-50 text-rose-700 text-xs font-extrabold rounded-full border border-rose-200 uppercase tracking-wider whitespace-nowrap">Rejected</span>
                            @endif
                        </div>

                        <!-- Document file actions & status selector -->
                        <div class="pt-3 border-t border-slate-200 space-y-3">
                            @if($doc->file_path)
                                <div class="flex items-center space-x-2 text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-3 py-1.5 rounded-md text-xs font-extrabold uppercase tracking-wide">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Document Uploaded</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <button type="button" onclick="openDocumentWebview('{{ route('facilitator.checklist_items.document', $doc) }}', '{{ $doc->requirement->name_en }}')" class="w-full py-2 bg-red-700 hover:bg-red-800 text-white rounded-md text-xs font-extrabold uppercase tracking-wider shadow-xs transition-colors flex items-center justify-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Preview</span>
                                    </button>

                                    <a href="{{ route('facilitator.checklist_items.document', $doc) }}" target="_blank" class="w-full py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-md text-xs font-extrabold uppercase tracking-wider transition-colors flex items-center justify-center space-x-1">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                        <span>New Tab</span>
                                    </a>
                                </div>

                                <button type="button" onclick="openOcrScanModal({{ $doc->id }}, '{{ addslashes($doc->requirement->name_en) }}', '{{ route('facilitator.checklist_items.document', $doc) }}', '{{ $doc->requirement->template && $doc->requirement->template->file_path ? route('facilitator.templates.view', $doc->requirement->template) : '' }}', '{{ addslashes($doc->requirement->template->name_en ?? '') }}')" class="w-full py-2 bg-gradient-to-r from-slate-900 to-red-950 hover:from-slate-800 hover:to-red-900 text-white rounded-md text-xs font-extrabold shadow-sm transition-all flex items-center justify-center space-x-1.5 uppercase tracking-wider border border-slate-700 hover:border-red-600" title="Scan document with OCR and compare against template and keywords">
                                    <svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>🔍 Scan & Compare (OCR)</span>
                                </button>

                                @if($doc->requirement->template && $doc->status !== 'approved')
                                    <button type="submit" form="auto-verify-form-{{ $doc->id }}" class="w-full py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-md text-xs font-extrabold shadow-sm transition-colors flex items-center justify-center space-x-1 uppercase tracking-wider" title="Read the document and check it against the template">
                                        <span>✨ Check Document Again</span>
                                    </button>
                                @endif

                                @php
                                    $reviewStyle = match ($doc->review_result) {
                                        'verified' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                                        'mismatch' => 'bg-rose-50 border-rose-200 text-rose-800',
                                        default => 'bg-amber-50 border-amber-200 text-amber-800',
                                    };
                                    $reviewLabel = match ($doc->review_result) {
                                        'verified' => 'Automatic check: looks correct',
                                        'mismatch' => 'Automatic check: possibly the wrong document',
                                        default => 'Automatic check: please look at this one',
                                    };
                                    $scorePercent = $doc->review_score !== null ? (int) round($doc->review_score * 100) : null;
                                @endphp
                                <div id="item-review-badge-{{ $doc->id }}" class="border rounded-md px-3 py-2 text-xs {{ $doc->review_result ? $reviewStyle : 'hidden' }}">
                                    <span class="block font-extrabold uppercase tracking-wider text-[10px]">
                                        <span id="item-review-label-{{ $doc->id }}">{{ $reviewLabel }}</span>
                                        <span id="item-review-score-{{ $doc->id }}" class="{{ $scorePercent !== null ? '' : 'hidden' }}">({{ $scorePercent }}% Match)</span>
                                    </span>
                                    <span id="item-review-note-{{ $doc->id }}" class="block mt-0.5 leading-snug">{{ $doc->review_note }}</span>
                                </div>

                                <div class="space-y-1">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Set Item Status</label>
                                    <select name="statuses[{{ $doc->id }}]" id="item-status-select-{{ $doc->id }}" class="w-full bg-white text-xs border border-slate-200 rounded-md px-3 py-2 text-slate-800 font-bold focus:outline-none focus:border-red-600 transition-all">
                                        <option value="pending" {{ $doc->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $doc->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ $doc->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </div>
                            @else
                                <div class="flex items-center space-x-2 text-slate-400 bg-slate-100 border border-slate-200 px-3 py-2 rounded-md text-xs font-bold uppercase tracking-wide select-none">
                                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <span>No File Uploaded</span>
                                </div>
                                <input type="hidden" name="statuses[{{ $doc->id }}]" value="pending">
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 py-8 text-center text-slate-400 text-xs italic">No checklist documents assigned to this service.</div>
                @endforelse
            </div>

            @if($uploadedDocs->isNotEmpty())
                <div class="flex justify-end pt-3 border-t border-slate-200">
                    <button type="submit" class="px-5 py-2.5 bg-red-700 hover:bg-red-800 text-white text-xs font-extrabold uppercase tracking-wider transition-all rounded-md shadow-xs flex items-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Save All Document Statuses</span>
                    </button>
                </div>
            @endif
        </form>

        <!-- Hidden Auto-Verify Forms -->
        @foreach($uploadedDocs as $doc)
            @if($doc->file_path && $doc->requirement->template && $doc->status !== 'approved')
                <form id="auto-verify-form-{{ $doc->id }}" action="{{ route('facilitator.checklist_items.auto_verify', $doc->id) }}" method="POST" class="hidden">
                    @csrf
                </form>
            @endif
        @endforeach
    </div>

    <!-- 4. Application Status Decision Card -->
    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 shadow-sm space-y-4">
        <div class="border-b border-slate-200 pb-3">
            <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider flex items-center">
                <span class="w-2.5 h-2.5 bg-red-700 mr-2 block"></span>
                Final Application Decision
            </h3>
        </div>

        @php
            $docCounts = $uploadedDocs->groupBy('status')->map->count();
            $missingDocs = $requirements->where('is_required', true)->filter(fn ($r) => ! optional($uploadedDocs->get($r->id))->file_path)->count();
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs max-w-2xl" aria-label="Document review summary">
            <div class="border border-emerald-200 bg-emerald-50 rounded-md p-2.5"><span class="block text-[10px] font-bold uppercase text-emerald-700">&#10003; Verified</span><span class="text-lg font-bold">{{ $docCounts['approved'] ?? 0 }}</span></div>
            <div class="border border-amber-200 bg-amber-50 rounded-md p-2.5"><span class="block text-[10px] font-bold uppercase text-amber-700">&#9888; Awaiting review</span><span class="text-lg font-bold">{{ $uploadedDocs->where('status', 'pending')->whereNotNull('file_path')->count() }}</span></div>
            <div class="border border-rose-200 bg-rose-50 rounded-md p-2.5"><span class="block text-[10px] font-bold uppercase text-rose-700">&#10005; Rejected</span><span class="text-lg font-bold">{{ $docCounts['rejected'] ?? 0 }}</span></div>
            <div class="border border-slate-200 bg-slate-50 rounded-md p-2.5"><span class="block text-[10px] font-bold uppercase text-slate-600">Required, missing</span><span class="text-lg font-bold">{{ $missingDocs }}</span></div>
        </div>

        <form id="decision-form" action="{{ route('facilitator.applications.update_status', $checklist->id) }}" method="POST" class="space-y-4 max-w-2xl" data-pending-docs="{{ $uploadedDocs->where('status', 'pending')->whereNotNull('file_path')->count() }}" data-missing-docs="{{ $missingDocs }}">
            @csrf

            <div class="space-y-1.5">
                <label for="status" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">Approval Status</label>
                <select name="status" id="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-md focus:bg-white focus:outline-none focus:border-red-600 transition-all text-xs text-slate-800 font-bold cursor-pointer">
                    <option value="pending" {{ $checklist->status === 'pending' ? 'selected' : '' }}>Pending Review (Keep in Queue)</option>
                    <option value="approved" {{ $checklist->status === 'approved' ? 'selected' : '' }}>Approved (Eligible / Completed)</option>
                    <option value="rejected" {{ $checklist->status === 'rejected' ? 'selected' : '' }}>Rejected / Denied</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="remarks" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">Remarks / Feedback to Resident <span id="remarks-required" class="text-rose-700 normal-case hidden">(required when rejecting)</span></label>
                <textarea name="remarks" id="remarks" rows="3" placeholder="Enter instructions or reason for rejection..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-md focus:bg-white focus:outline-none focus:border-red-600 transition-all text-xs text-slate-800 font-medium">{{ old('remarks', $checklist->remarks) }}</textarea>
            </div>

            <button type="submit" id="decision-submit" class="px-6 py-3 bg-red-700 hover:bg-red-800 text-white rounded-md font-extrabold text-xs uppercase tracking-wider shadow-xs transition-all flex items-center space-x-2">
                <span>Submit Final Decision</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </form>

        @if($nextPendingApplication)
            <a href="{{ route('facilitator.applications.show', $nextPendingApplication->id) }}" class="inline-flex text-xs font-bold text-red-700 hover:underline">Skip to next pending application &rarr;</a>
        @endif
    </div>

</div>

<!-- Document Webview Modal -->
<div id="document-webview-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-lg border border-slate-200 max-w-5xl w-full h-[88vh] p-5 sm:p-6 shadow-2xl flex flex-col justify-between relative overflow-hidden">
        <!-- Header & Zoom Toolbar -->
        <div class="border-b border-slate-200 pb-3 mb-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center space-x-2 min-w-0">
                <span class="w-2.5 h-2.5 bg-red-700 block shrink-0"></span>
                <h3 id="modal-document-title" class="text-xs font-bold uppercase tracking-wider text-slate-800 truncate">
                    Document Preview
                </h3>
            </div>

            <div class="flex items-center space-x-1.5">
                <button type="button" onclick="adjustPreviewZoom(-0.25)" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-xs font-extrabold transition-colors" title="Zoom Out (-)">
                    &minus;
                </button>
                <span id="modal-zoom-level" class="min-w-[52px] text-center text-[11px] font-extrabold text-slate-700 bg-slate-50 border border-slate-200 rounded-md px-2 py-1">
                    100%
                </span>
                <button type="button" onclick="adjustPreviewZoom(0.25)" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-xs font-extrabold transition-colors" title="Zoom In (+)">
                    &#43;
                </button>
                <button type="button" onclick="resetPreviewZoom()" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-[10px] font-extrabold uppercase tracking-wider transition-colors" title="Reset Zoom">
                    Fit
                </button>
                <button type="button" onclick="rotatePreviewImage()" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-[10px] font-extrabold uppercase tracking-wider transition-colors" title="Rotate 90°">
                    Rotate
                </button>
                <button type="button" onclick="closeDocumentWebview()" class="ml-2 text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors focus:outline-none" title="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Zoomable Viewport -->
        <div id="modal-document-viewport" class="flex-grow bg-slate-900/5 border border-slate-200 rounded-md relative overflow-auto flex select-none cursor-grab active:cursor-grabbing">
            <div id="modal-image-wrapper" class="m-auto p-4 flex items-center justify-center">
                <img id="modal-document-image" src="" alt="Document Preview" class="max-w-full max-h-[68vh] object-contain shadow-md bg-white rounded-xs transition-[width,transform] duration-100 ease-out" draggable="false" />
            </div>
            <iframe id="modal-document-iframe" src="" class="w-full h-full border-none hidden"></iframe>
        </div>

        <div class="mt-3 flex items-center justify-between text-[11px] text-slate-400">
            <span>Tip: Scroll wheel or double-click to zoom &bull; Drag to pan when zoomed in</span>
            <button type="button" onclick="closeDocumentWebview()" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-extrabold uppercase tracking-wider rounded-md shadow-xs transition-colors">
                Close Preview
            </button>
        </div>
    </div>
</div>

<!-- OCR Scanner & Comparison Modal -->
<div id="ocr-scan-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/80 backdrop-blur-xs p-3 sm:p-5">
    <div class="bg-white rounded-xl border border-slate-200 max-w-6xl w-full h-[92vh] shadow-2xl flex flex-col justify-between overflow-hidden">
        
        <!-- Header -->
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/80 flex items-center justify-between shrink-0">
            <div class="flex items-center space-x-2.5">
                <span class="w-3 h-3 bg-red-700 rounded-xs block shrink-0"></span>
                <div>
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center space-x-2">
                        <span>OCR Scanner & Comparison Engine</span>
                        <span id="ocr-modal-status-badge" class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-100 text-red-800 border border-red-200">
                            Live Scanner
                        </span>
                    </h3>
                    <p class="text-[11px] text-slate-500 font-medium">
                        Target Requirement: <span id="ocr-modal-req-title" class="font-bold text-slate-800">Requirement</span>
                    </p>
                </div>
            </div>
            
            <button type="button" onclick="closeOcrScanModal()" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Body: 2-Column Side-by-Side Comparison -->
        <div class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-4 bg-slate-100/60">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 h-full">
                
                <!-- Left: Submitted Document with Laser Scanner Overlay -->
                <div class="flex flex-col bg-white rounded-lg border border-slate-200 p-3 shadow-xs">
                    <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span>Resident Submitted Document</span>
                        </span>
                        <span id="ocr-doc-scan-state" class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">
                            Scanning Target
                        </span>
                    </div>

                    <!-- Image Frame with Animated Scanning Overlay -->
                    <div class="relative flex-1 min-h-[340px] max-h-[52vh] bg-slate-900 rounded-md overflow-hidden flex items-center justify-center p-2">
                        <img id="ocr-doc-img" src="" alt="Submitted Document" class="max-h-full max-w-full object-contain rounded shadow-md">

                        <!-- High Tech Laser Scan Overlay -->
                        <div id="ocr-scan-overlay" class="absolute inset-0 pointer-events-none overflow-hidden">
                            <!-- Matrix/Grid Effect -->
                            <div class="absolute inset-0 bg-[radial-gradient(#06b6d4_1px,transparent_1px)] [background-size:16px_16px] opacity-25"></div>
                            
                            <!-- Scanner Corner HUD Brackets -->
                            <div class="absolute top-3 left-3 w-6 h-6 border-t-2 border-l-2 border-cyan-400"></div>
                            <div class="absolute top-3 right-3 w-6 h-6 border-t-2 border-r-2 border-cyan-400"></div>
                            <div class="absolute bottom-3 left-3 w-6 h-6 border-b-2 border-l-2 border-cyan-400"></div>
                            <div class="absolute bottom-3 right-3 w-6 h-6 border-b-2 border-r-2 border-cyan-400"></div>

                            <!-- Animated Glowing Laser Beam -->
                            <div class="absolute left-0 right-0 h-1 bg-gradient-to-r from-transparent via-cyan-400 to-transparent shadow-[0_0_15px_#22d3ee,0_0_30px_#06b6d4] animate-ocr-laser"></div>

                            <!-- Scanning Status HUD -->
                            <div id="ocr-scanning-hud" class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-slate-950/90 border border-cyan-500/60 text-cyan-300 px-4 py-1.5 rounded-full text-[10px] font-black tracking-widest uppercase flex items-center space-x-2 shadow-xl backdrop-blur-xs">
                                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                                <span>Scanning Document & Extracting OCR Data...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Template & Keyword Matcher -->
                <div class="flex flex-col bg-white rounded-lg border border-slate-200 p-3 shadow-xs space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-red-600"></span>
                            <span>Official Reference Template & Keywords</span>
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200">
                            Verification Standard
                        </span>
                    </div>

                    <!-- Template Image / Reference Area -->
                    <div class="relative h-[220px] bg-slate-100 rounded-md overflow-hidden flex items-center justify-center p-2 border border-slate-200">
                        <img id="ocr-template-img" src="" alt="Template Reference" class="max-h-full max-w-full object-contain rounded shadow-xs hidden">
                        <div id="ocr-template-placeholder" class="text-center p-4">
                            <svg class="w-8 h-8 text-slate-400 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="text-xs font-bold text-slate-600 block">Keyword Verification Standard</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Matching document against configured keywords & criteria</span>
                        </div>
                    </div>

                    <!-- Target Keywords Comparison -->
                    <div class="space-y-1.5 bg-slate-50 p-3 rounded-lg border border-slate-200">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider">
                            Required Words / Keywords Found
                        </label>
                        <div id="ocr-keywords-container" class="flex flex-wrap gap-1.5 min-h-[32px] items-center">
                            <!-- Injected dynamically -->
                        </div>
                    </div>

                    <!-- Scan Results Card (Shown when scan completes) -->
                    <div id="ocr-results-panel" class="p-3.5 rounded-lg border border-slate-200 bg-white space-y-2.5 transition-all hidden">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Overall Document Match</span>
                                <div class="flex items-baseline space-x-2 mt-0.5">
                                    <span id="ocr-score-percentage" class="text-3xl font-black text-emerald-600">0%</span>
                                    <span id="ocr-match-badge" class="px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Calculating...
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">Match Confidence</span>
                                <span id="ocr-engine-tag" class="text-xs font-black text-slate-700">Tesseract OCR</span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden border border-slate-200">
                            <div id="ocr-score-bar" class="h-3 rounded-full bg-emerald-500 transition-all duration-700" style="width: 0%"></div>
                        </div>

                        <!-- Description Note -->
                        <p id="ocr-score-desc" class="text-xs text-slate-600 leading-snug font-medium pt-1 border-t border-slate-100">
                            Analyzing document contents...
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <span id="ocr-status-message" class="text-xs text-slate-500 font-semibold">
                Scanning document...
            </span>

            <div class="flex items-center space-x-2">
                <button type="button" onclick="closeOcrScanModal()" class="px-4 py-2 border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-extrabold uppercase tracking-wider rounded-md transition-colors">
                    Close
                </button>
                <button type="button" id="ocr-rescan-btn" onclick="rerunCurrentOcrScan()" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-extrabold uppercase tracking-wider rounded-md transition-colors flex items-center space-x-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Rescan</span>
                </button>
                <button type="button" id="ocr-confirm-btn" onclick="confirmOcrVerification()" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold uppercase tracking-wider rounded-md shadow-sm transition-all flex items-center space-x-1.5 opacity-50 cursor-not-allowed" disabled>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Confirm & Mark as Verified</span>
                </button>
            </div>
        </div>

    </div>
</div>

<style>
@keyframes ocrLaserPulse {
    0% { top: 0%; opacity: 0.95; }
    50% { top: calc(100% - 4px); opacity: 1; }
    100% { top: 0%; opacity: 0.95; }
}
.animate-ocr-laser {
    animation: ocrLaserPulse 2.4s ease-in-out infinite;
}
</style>

<script>
    (function () {
        const form = document.getElementById('decision-form');
        if (!form) return;
        const statusEl = document.getElementById('status');
        const remarksEl = document.getElementById('remarks');
        const hint = document.getElementById('remarks-required');
        const sync = () => {
            const rejecting = statusEl.value === 'rejected';
            remarksEl.required = rejecting;
            hint.classList.toggle('hidden', !rejecting);
        };
        statusEl.addEventListener('change', sync);
        sync();

        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === '1') return;
            const decision = statusEl.value;
            if (decision === 'pending') return;
            e.preventDefault();
            let message = 'Set this application to ' + decision.toUpperCase() + '? The resident will be notified by email/SMS.';
            if (decision === 'approved') {
                const pending = parseInt(form.dataset.pendingDocs, 10), missing = parseInt(form.dataset.missingDocs, 10);
                if (pending > 0) message += ' Warning: ' + pending + ' uploaded document(s) have not been reviewed.';
                if (missing > 0) message += ' Warning: ' + missing + ' required document(s) are missing.';
            }
            showConfirmModal(message, () => { form.dataset.confirmed = '1'; form.submit(); }, 'Confirm decision');
        });
    })();

    let previewZoom = 1;
    let previewRotation = 0;
    let previewBaseWidth = 0;
    let isPanningPreview = false;
    let panStartX = 0;
    let panStartY = 0;
    let panScrollLeft = 0;
    let panScrollTop = 0;

    function computeBaseFitWidth() {
        const img = document.getElementById('modal-document-image');
        const viewport = document.getElementById('modal-document-viewport');
        if (!img || !viewport || !img.naturalWidth || !img.naturalHeight) return 0;

        const availW = Math.max(200, viewport.clientWidth - 32);
        const availH = Math.max(200, viewport.clientHeight - 32);
        const scale = Math.min(availW / img.naturalWidth, availH / img.naturalHeight, 1);
        return Math.round(img.naturalWidth * scale);
    }

    function updatePreviewTransform() {
        const img = document.getElementById('modal-document-image');
        const label = document.getElementById('modal-zoom-level');
        if (!img || !label) return;

        if (!previewBaseWidth) {
            previewBaseWidth = computeBaseFitWidth() || img.clientWidth || 600;
        }

        if (previewZoom === 1) {
            img.style.maxWidth = '100%';
            img.style.maxHeight = '68vh';
            img.style.width = previewBaseWidth ? previewBaseWidth + 'px' : 'auto';
        } else {
            img.style.maxWidth = 'none';
            img.style.maxHeight = 'none';
            img.style.width = Math.round(previewBaseWidth * previewZoom) + 'px';
        }

        img.style.transform = `rotate(${previewRotation}deg)`;
        label.textContent = Math.round(previewZoom * 100) + '%';
    }

    function adjustPreviewZoom(delta) {
        previewZoom = Math.min(4, Math.max(0.5, Math.round((previewZoom + delta) * 100) / 100));
        updatePreviewTransform();
    }

    function resetPreviewZoom() {
        previewZoom = 1;
        previewRotation = 0;
        previewBaseWidth = computeBaseFitWidth();
        updatePreviewTransform();
        const viewport = document.getElementById('modal-document-viewport');
        if (viewport) {
            viewport.scrollTop = 0;
            viewport.scrollLeft = 0;
        }
    }

    function rotatePreviewImage() {
        previewRotation = (previewRotation + 90) % 360;
        updatePreviewTransform();
    }

    function openDocumentWebview(fileUrl, title) {
        const modal = document.getElementById('document-webview-modal');
        const img = document.getElementById('modal-document-image');
        const wrapper = document.getElementById('modal-image-wrapper');
        const iframe = document.getElementById('modal-document-iframe');
        const titleElem = document.getElementById('modal-document-title');

        if (modal && img && wrapper && iframe && titleElem) {
            titleElem.innerText = title;
            previewBaseWidth = 0;
            previewZoom = 1;
            previewRotation = 0;

            img.classList.remove('hidden');
            wrapper.classList.remove('hidden');
            iframe.classList.add('hidden');
            iframe.src = '';

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            img.onload = function () {
                previewBaseWidth = computeBaseFitWidth();
                resetPreviewZoom();
            };
            img.onerror = function () {
                img.classList.add('hidden');
                wrapper.classList.add('hidden');
                iframe.classList.remove('hidden');
                iframe.src = fileUrl;
            };
            img.src = fileUrl;
        }
    }

    function closeDocumentWebview() {
        const modal = document.getElementById('document-webview-modal');
        const img = document.getElementById('modal-document-image');
        const iframe = document.getElementById('modal-document-iframe');

        if (modal) {
            modal.classList.add('hidden');
            if (img) img.src = '';
            if (iframe) iframe.src = '';
            document.body.classList.remove('overflow-hidden');
        }
    }

    (function () {
        const viewport = document.getElementById('modal-document-viewport');
        if (!viewport) return;

        viewport.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.2 : -0.2;
            adjustPreviewZoom(delta);
        }, { passive: false });

        viewport.addEventListener('dblclick', () => {
            if (previewZoom === 1) {
                previewZoom = 2;
                updatePreviewTransform();
            } else {
                resetPreviewZoom();
            }
        });

        viewport.addEventListener('mousedown', (e) => {
            if (e.button !== 0) return;
            isPanningPreview = true;
            panStartX = e.clientX;
            panStartY = e.clientY;
            panScrollLeft = viewport.scrollLeft;
            panScrollTop = viewport.scrollTop;
        });

        window.addEventListener('mousemove', (e) => {
            if (!isPanningPreview) return;
            viewport.scrollLeft = panScrollLeft - (e.clientX - panStartX);
            viewport.scrollTop = panScrollTop - (e.clientY - panStartY);
        });

        window.addEventListener('mouseup', () => {
            isPanningPreview = false;
        });
    })();

    let currentOcrItemId = null;
    let currentOcrScanData = null;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    function openOcrScanModal(itemId, reqName, docUrl, templateUrl, keywords) {
        currentOcrItemId = itemId;
        currentOcrScanData = null;

        const modal = document.getElementById('ocr-scan-modal');
        if (!modal) return;

        document.getElementById('ocr-modal-req-title').textContent = reqName;

        const docImg = document.getElementById('ocr-doc-img');
        docImg.src = docUrl;

        const tmplImg = document.getElementById('ocr-template-img');
        const tmplPlaceholder = document.getElementById('ocr-template-placeholder');
        if (templateUrl) {
            tmplImg.src = templateUrl;
            tmplImg.classList.remove('hidden');
            tmplPlaceholder.classList.add('hidden');
        } else {
            tmplImg.src = '';
            tmplImg.classList.add('hidden');
            tmplPlaceholder.classList.remove('hidden');
        }

        const kwContainer = document.getElementById('ocr-keywords-container');
        const kwList = keywords ? keywords.split(',').map(s => s.trim()).filter(Boolean) : [];
        if (kwList.length > 0) {
            kwContainer.innerHTML = kwList.map(k => `
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                    ${escapeHtml(k)}
                </span>
            `).join(' ');
        } else {
            kwContainer.innerHTML = `<span class="text-xs text-slate-400 italic">No specific keywords configured</span>`;
        }

        document.getElementById('ocr-scan-overlay').classList.remove('hidden');
        document.getElementById('ocr-scanning-hud').classList.remove('hidden');
        document.getElementById('ocr-results-panel').classList.add('hidden');
        document.getElementById('ocr-confirm-btn').disabled = true;
        document.getElementById('ocr-confirm-btn').classList.add('opacity-50', 'cursor-not-allowed');
        document.getElementById('ocr-confirm-btn').innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>Confirm & Mark as Verified</span>
        `;
        document.getElementById('ocr-status-message').textContent = 'Live OCR scanning in progress...';
        document.getElementById('ocr-doc-scan-state').textContent = 'Scanning Target';
        document.getElementById('ocr-doc-scan-state').className = 'text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200';

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        runOcrScan(itemId);
    }

    function rerunCurrentOcrScan() {
        if (currentOcrItemId) {
            runOcrScan(currentOcrItemId);
        }
    }

    function runOcrScan(itemId) {
        const overlay = document.getElementById('ocr-scan-overlay');
        const hud = document.getElementById('ocr-scanning-hud');
        const results = document.getElementById('ocr-results-panel');
        const confirmBtn = document.getElementById('ocr-confirm-btn');

        overlay.classList.remove('hidden');
        hud.classList.remove('hidden');
        results.classList.add('hidden');
        confirmBtn.disabled = true;
        confirmBtn.classList.add('opacity-50', 'cursor-not-allowed');
        document.getElementById('ocr-status-message').textContent = 'Live OCR scanning in progress...';
        document.getElementById('ocr-doc-scan-state').textContent = 'Scanning Target';

        fetch(`/facilitator/checklist-items/${itemId}/scan-ocr`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            }
        })
        .then(res => res.json())
        .then(data => {
            currentOcrScanData = data;
            setTimeout(() => {
                overlay.classList.add('hidden');
                hud.classList.add('hidden');
                results.classList.remove('hidden');
                displayOcrResults(data);
            }, 1000);
        })
        .catch(err => {
            overlay.classList.add('hidden');
            hud.classList.add('hidden');
            results.classList.remove('hidden');
            document.getElementById('ocr-status-message').textContent = 'Scan error. You may still manually verify.';
            displayOcrResults({
                status: 'review',
                score: 0.5,
                percentage: 50,
                message: 'Automatic scanner service encountered an issue. Facilitator review required.'
            });
        });
    }

    function displayOcrResults(data) {
        const percentage = data.percentage ?? Math.round((data.score || 0) * 100);
        const scoreElem = document.getElementById('ocr-score-percentage');
        const barElem = document.getElementById('ocr-score-bar');
        const badgeElem = document.getElementById('ocr-match-badge');
        const descElem = document.getElementById('ocr-score-desc');
        const confirmBtn = document.getElementById('ocr-confirm-btn');
        const engineElem = document.getElementById('ocr-engine-tag');

        scoreElem.textContent = `${percentage}%`;
        barElem.style.width = `${Math.min(100, Math.max(5, percentage))}%`;
        if (engineElem) engineElem.textContent = data.method ? data.method.toUpperCase() : 'OCR Engine';

        if (data.status === 'verified' || percentage >= 75) {
            scoreElem.className = 'text-3xl font-black text-emerald-600';
            barElem.className = 'h-3 rounded-full bg-emerald-500 transition-all duration-700';
            badgeElem.className = 'px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200';
            badgeElem.textContent = 'High Confidence Match';
            document.getElementById('ocr-doc-scan-state').textContent = 'Match Verified';
            document.getElementById('ocr-doc-scan-state').className = 'text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200';
        } else if (data.status === 'review' || percentage >= 40) {
            scoreElem.className = 'text-3xl font-black text-amber-600';
            barElem.className = 'h-3 rounded-full bg-amber-500 transition-all duration-700';
            badgeElem.className = 'px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-full bg-amber-50 text-amber-700 border border-amber-200';
            badgeElem.textContent = 'Review Recommended';
            document.getElementById('ocr-doc-scan-state').textContent = 'Review Needed';
            document.getElementById('ocr-doc-scan-state').className = 'text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200';
        } else {
            scoreElem.className = 'text-3xl font-black text-rose-600';
            barElem.className = 'h-3 rounded-full bg-rose-500 transition-all duration-700';
            badgeElem.className = 'px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-full bg-rose-50 text-rose-700 border border-rose-200';
            badgeElem.textContent = 'Mismatch Detected';
            document.getElementById('ocr-doc-scan-state').textContent = 'Mismatch';
            document.getElementById('ocr-doc-scan-state').className = 'text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200';
        }

        descElem.textContent = data.note || data.message || 'Scan completed successfully.';
        document.getElementById('ocr-status-message').textContent = `Scan completed with ${percentage}% match. Review and confirm.`;

        const kwContainer = document.getElementById('ocr-keywords-container');
        const allKw = data.all_keywords && data.all_keywords.length > 0 ? data.all_keywords : (data.found || []);
        const foundKw = (data.found || []).map(s => s.toLowerCase());

        if (allKw.length > 0) {
            kwContainer.innerHTML = allKw.map(k => {
                const isFound = foundKw.some(f => f.includes(k.toLowerCase()) || k.toLowerCase().includes(f));
                if (isFound) {
                    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">✓ ${escapeHtml(k)}</span>`;
                } else {
                    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">✗ ${escapeHtml(k)}</span>`;
                }
            }).join(' ');
        }

        confirmBtn.disabled = false;
        confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        confirmBtn.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>Confirm & Mark as Verified (${percentage}%)</span>
        `;
    }

    function confirmOcrVerification() {
        if (!currentOcrItemId || !currentOcrScanData) return;
        const btn = document.getElementById('ocr-confirm-btn');
        btn.disabled = true;
        btn.textContent = 'Marking as verified...';

        const percentage = currentOcrScanData.percentage ?? Math.round((currentOcrScanData.score || 0) * 100);

        fetch(`/facilitator/checklist-items/${currentOcrItemId}/mark-verified`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            },
            body: JSON.stringify({
                status: 'approved',
                score: currentOcrScanData.score ?? 1.0,
                note: currentOcrScanData.note || currentOcrScanData.message || 'Verified via OCR scan.'
            })
        })
        .then(res => res.json())
        .then(data => {
            const select = document.getElementById(`item-status-select-${currentOcrItemId}`);
            if (select) select.value = 'approved';

            const pill = document.getElementById(`item-status-pill-${currentOcrItemId}`);
            if (pill) {
                pill.className = 'px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-extrabold rounded-full border border-emerald-200 uppercase tracking-wider whitespace-nowrap';
                pill.textContent = 'Approved';
            }

            const reviewBadge = document.getElementById(`item-review-badge-${currentOcrItemId}`);
            const reviewLabel = document.getElementById(`item-review-label-${currentOcrItemId}`);
            const reviewScore = document.getElementById(`item-review-score-${currentOcrItemId}`);
            const reviewNote = document.getElementById(`item-review-note-${currentOcrItemId}`);

            if (reviewBadge) {
                reviewBadge.className = 'border rounded-md px-3 py-2 text-xs bg-emerald-50 border-emerald-200 text-emerald-800';
                reviewBadge.classList.remove('hidden');
            }
            if (reviewLabel) reviewLabel.textContent = 'Automatic check: looks correct';
            if (reviewScore) {
                reviewScore.textContent = `(${data.percentage ?? percentage}% Match)`;
                reviewScore.classList.remove('hidden');
            }
            if (reviewNote) reviewNote.textContent = data.note || 'Document verified successfully.';

            btn.innerHTML = `<span>✓ Marked as Verified (${data.percentage ?? percentage}%)!</span>`;
            document.getElementById('ocr-status-message').textContent = `Document verified and marked as approved (${data.percentage ?? percentage}% Match).`;

            setTimeout(() => {
                closeOcrScanModal();
            }, 1000);
        })
        .catch(err => {
            btn.disabled = false;
            btn.textContent = 'Retry Confirmation';
        });
    }

    function closeOcrScanModal() {
        const modal = document.getElementById('ocr-scan-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            const docImg = document.getElementById('ocr-doc-img');
            const tmplImg = document.getElementById('ocr-template-img');
            if (docImg) docImg.src = '';
            if (tmplImg) tmplImg.src = '';
        }
    }
</script>
@endsection
