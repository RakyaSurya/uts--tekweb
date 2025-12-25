{{-- @extends('layouts.app')
@section('content_title','Data Kategori')
@section('content')
    <div class="card">
        <div class="card-header">
        <h4 class="card-title">Data Kategori </h4>
        </div>
        <div class="card-body table-responsive" style="width: 100%">
            <table class="table table-sm table-responsive w-100" id="table2">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategori as $index => $item)
                        <tr>
                            <td>{{  $index + 1 }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->deskripsi}}</td>
                            <td></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection --}}


@extends('layouts.app')
@section('content_title','Data Kategori')
@section('content')

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Data Kategori</h4>
    </div>

    <!-- Card body tanpa padding agar tabel memenuhi lebar -->
    <div class="card-body p-0">
        @if ($errors->any())
        <div class="alert alert-danger d-flex flex-column">
        @foreach ($errors->all() as $errors)
              <small class="text-white my-2">{{ $errors }}</small>
        @endforeach
        </div>
        @endif

        <!-- Wrapper yang benar untuk membuat tabel full width -->
        <div class="table-responsive">
            <div class="d-flex justify-content-end mb-2">
            <x-kategori.FormKategori/>
            </div>
            <table class="table table-sm table-bordered w-100" id="table2">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 120px;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategori as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>
                           <div class="d-flex align-items-center">
                            <x-kategori.FormKategori :id="$item->id" />
                                <a href="{{ route('master-data.kategori.destroy', $item->id) }}"data-confirm-delete='true' class="btn btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>
                           </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

@endsection
