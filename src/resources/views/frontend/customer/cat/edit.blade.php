@extends('frontend.layouts.app')

@section('title', 'Edit Kucing')

@section('content')

<section class="section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                Kucing Saya
            </span>

            <h2 class="section-title">
                Edit Kucing
            </h2>

            <p class="section-desc">
                Perbarui data kucing Anda.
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
            action="{{ route('customer.cats.update', $cat) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Nama Kucing</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $cat->name) }}"
                    required>

            </div>

            <div class="form-group">

                <label>Ras</label>

                <input
                    type="text"
                    name="breed"
                    class="form-control"
                    value="{{ old('breed', $cat->breed) }}"
                    required>

            </div>

            <div class="form-group">

                <label>Umur</label>

                <input
                    type="number"
                    name="age"
                    class="form-control"
                    value="{{ old('age', $cat->age) }}"
                    required>

            </div>

            <div class="form-group">

                <label>Satuan Umur</label>

                <select
                    name="age_type"
                    class="form-control">

                    <option value="month" {{ old('age_type', $cat->age_type) == 'month' ? 'selected' : '' }}>
                        Bulan
                    </option>

                    <option value="year" {{ old('age_type', $cat->age_type) == 'year' ? 'selected' : '' }}>
                        Tahun
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Jenis Kelamin</label>

                <select
                    name="gender"
                    class="form-control">

                    <option value="male" {{ old('gender', $cat->gender) == 'male' ? 'selected' : '' }}>
                        Jantan
                    </option>

                    <option value="female" {{ old('gender', $cat->gender) == 'female' ? 'selected' : '' }}>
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
                    value="{{ old('weight', $cat->weight) }}"
                    required>

            </div>

            <div class="form-group">

                <label>Kondisi Kesehatan</label>

                <textarea
                    name="health_condition"
                    class="form-control">{{ old('health_condition', $cat->health_condition) }}</textarea>

            </div>

            <div class="form-group">

                <label>Catatan Khusus</label>

                <textarea
                    name="special_note"
                    class="form-control">{{ old('special_note', $cat->special_note) }}</textarea>

            </div>

            @if($cat->photo)
                <div class="form-group">
                    <label>Foto Saat Ini</label><br>

                    <img
                        src="{{ asset('storage/' . $cat->photo) }}"
                        width="150"
                        style="border-radius:10px">
                </div>
            @endif

            <div class="form-group">

                <label>Ganti Foto (Opsional)</label>

                <input
                    type="file"
                    name="photo"
                    class="form-control">

            </div>

            <button class="btn btn-primary">
                Update Kucing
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