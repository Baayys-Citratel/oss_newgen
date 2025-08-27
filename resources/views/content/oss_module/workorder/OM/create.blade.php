@php
    $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Create Order OM')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('page-script')
    @vite(['resources/assets/js/cards-advance.js'])
@endsection

@section('content')
    <form action="#" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Baris Atas -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Order From Klien *</label>
                        <select class="form-select" name="order_from_client">
                            <option selected disabled>Pilih Klien</option>
                            <option>Client A</option>
                            <option>Client B</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Type Of Work *</label>
                        <select class="form-select" name="type_of_work">
                            <option selected disabled>Pilih Type Of Work</option>
                            <option>Work 1</option>
                            <option>Work 2</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tipe Upload *</label>
                        <select class="form-select" name="tipe_upload">
                            <option selected disabled>Tipe Upload</option>
                            <option>Upload 1</option>
                            <option>Upload 2</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Upload</label>
                        <input type="file" class="form-control" name="upload_file">
                    </div>
                </div>
            </div>
        </div>
        <!-- CKT Order & Additional Data -->
        <div class="row">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <strong>CKT Order</strong>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Issue Category *</label>
                                <select class="form-select" name="issue_category" required>
                                    <option selected disabled>Pilih Issue Category</option>
                                    <option>Category 1</option>
                                    <option>Category 2</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ticket ID/TT FLP *</label>
                                <input type="text" class="form-control" name="ticket_id_flp"
                                    placeholder="Partner Work Order ID" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Customer FLP Ticket Id *</label>
                                <input type="text" class="form-control" name="customer_flp_ticket_id"
                                    placeholder="Cust ID Klien" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Customer FLP Name *</label>
                                <input type="text" class="form-control" name="customer_flp_name"
                                    placeholder="Customer Name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" placeholder="Alamat"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Project</label>
                                <select class="form-select" name="nama_project">
                                    <option selected disabled>Pilih Nama Project</option>
                                    <option>Project 1</option>
                                    <option>Project 2</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prioritas</label>
                                <input type="text" class="form-control" name="prioritas" placeholder="Priority">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Notes</label>
                                <input type="text" class="form-control" name="notes" placeholder="Notes">
                            </div>
                        </div>
                        <!-- Segment -->
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h6>Segment</h6>
                                </div>
                                <div class="col-lg-3 ms-auto">
                                    <select class="form-select" name="auto">
                                        <option selected>Auto</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Provinsi *</label>
                                    <select class="form-select" name="provinsi" required>
                                        <option selected disabled>Pilih Provinsi</option>
                                        <option>Provinsi 1</option>
                                        <option>Provinsi 2</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kota *</label>
                                    <select class="form-select" name="kota" required>
                                        <option selected disabled>Pilih Kota</option>
                                        <option>Kota 1</option>
                                        <option>Kota 2</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Ring ID *</label>
                                    <select class="form-select" name="ring_id" required>
                                        <option selected disabled>Pilih Ring ID</option>
                                        <option>Ring 1</option>
                                        <option>Ring 2</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Span Name *</label>
                                    <select class="form-select" name="span_name" required>
                                        <option selected disabled>Pilih Span Name</option>
                                        <option>Span 1</option>
                                        <option>Span 2</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End CKT Order -->
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <strong>Additional Data Information From Client</strong>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center" style="min-height:300px;">
                        <span class="text-muted text-center">Pilih klien, tipe WO &amp; tipe Upload terlebih dahulu!</span>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-success">Submit <i class="bx bx-check"></i></button>
            </div>
        </div>
    </form>
@endsection
