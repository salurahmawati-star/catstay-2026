@extends('frontend.layouts.app')

@section('title', 'Tambah Kucing')

@section('content')

<section class="section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                Kucing Saya
            </span>

            <h2 class="section-title">
                Tambah Kucing
            </h2>

            <p class="section-desc">
                Isi data kucing yang akan dititipkan.
            </p>

        </div>

        @if($errors->any())

            <div style="background:#FEE2E2;padding:15px;border-radius:12px;margin-bottom:20px">

                <ul>

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form
            action="{{ route('customer.cats.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-group">

                <label>Nama Kucing</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    required>

            </div>

            <div class="form-group">

                <label>Ras</label>

                <input
                    type="text"
                    name="breed"
                    class="form-control"
                    value="{{ old('breed') }}"
                    required>

            </div>

            <div class="form-group">

                <label>Umur</label>

                <input
                    type="number"
                    name="age"
                    class="form-control"
                    value="{{ old('age') }}"
                    required>

            </div>

            <div class="form-group">

                <label>Satuan Umur</label>

                <select
                    name="age_type"
                    class="form-control">

                    <option value="month">Bulan</option>

                    <option value="year">Tahun</option>

                </select>

            </div>

            <div class="form-group">

                <label>Jenis Kelamin</label>

                <select
                    name="gender"
                    class="form-control">

                    <option value="male">
                        Jantan
                    </option>

                    <option value="female">
                        Betina
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Berat (Kg)</label>

                <input
                    type="number"
                    step="0.1"
                    name="weight"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Kondisi Kesehatan</label>

                <textarea
                    name="health_condition"
                    class="form-control"></textarea>

            </div>

            <div class="form-group">

                <label>Catatan Khusus</label>

                <textarea
                    name="special_note"
                    class="form-control"></textarea>

            </div>

            <div class="form-group">

                <label>Foto</label>

                <input
                    type="file"
                    name="photo"
                    class="form-control">

            </div>

            <button
                class="btn btn-primary">

                Simpan Kucing

            </button>

            <a
                href="{{ route('customer.cats.index') }}"
                class="btn btn-ghost">

                Kembali

            </a>

        </form>

    </div>

</section>

@endsection