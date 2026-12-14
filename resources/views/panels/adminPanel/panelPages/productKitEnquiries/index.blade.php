@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-shop.css') }}">

    <div class="app-main__inner">
        <div class="main-card mb-3 card">
            <div class="premium-card-header">
                <div class="premium-header-title-area">
                    <div class="premium-header-icon-wrapper" style="background: linear-gradient(135deg, #2563eb, #0ea5e9);">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div class="premium-header-text-group">
                        <h4 class="premium-header-main-title">Product Kit Q&amp;A / Enquiries</h4>
                        <span class="premium-header-subtitle">Answer technical and bulk customer questions submitted on kit detail pages</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Kit</th>
                                <th>Asked By</th>
                                <th>Question &amp; Reply</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enquiries as $enq)
                                <tr>
                                    <td>#{{ $enq->pk_enquiry_id }}</td>
                                    <td>{{ $enq->productKit->productKit_Name ?? ('Kit #' . $enq->pk_enquiry_productKit_id) }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ $enq->pk_enquiry_name }}</div>
                                        <small class="text-muted">{{ $enq->pk_enquiry_email }}</small>
                                        @if ($enq->pk_enquiry_phone)
                                            <div><small>{{ $enq->pk_enquiry_phone }}</small></div>
                                        @endif
                                    </td>
                                    <td>
                                        <p class="mb-2 font-weight-bold">{{ $enq->pk_enquiry_question }}</p>
                                        <form method="POST" action="{{ route('admin.productKitEnquiries.answer', $enq->pk_enquiry_id) }}" class="d-flex" style="gap: 8px;">
                                            @csrf
                                            <input type="text" name="pk_enquiry_answer" class="form-control form-control-sm"
                                                   value="{{ $enq->pk_enquiry_answer }}" placeholder="Type official reply...">
                                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No enquiries found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $enquiries->links() }}</div>
            </div>
        </div>
    </div>
@endsection
