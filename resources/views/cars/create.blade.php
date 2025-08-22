@extends('layouts.app')

@section('title', 'Create Cars')

@section('content')
    <div class="container py-5">
        <div class="card shadow-lg border-0 rounded-4" style="background: #0F172A;">
            <div class="card-body p-4 p-md-5">
                <h1 class="fw-bold mb-4 text-white text-center">Create Cars</h1>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Car Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label text-white">Car Name</label>
                        <input type="text" name="name" id="name" class="form-control border-0 shadow-sm"
                            placeholder="Enter car name" required>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label for="price" class="form-label text-white">Price</label>
                        <input type="number" name="price" id="price" class="form-control border-0 shadow-sm"
                            placeholder="Enter price per day" required>
                    </div>

                    <!-- Plate Number -->
                    <div class="mb-3">
                        <label for="plate_number" class="form-label text-white">Plate Number</label>
                        <input type="text" name="plate_number" id="plate_number" class="form-control border-0 shadow-sm"
                            placeholder="Enter plate number" required>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label text-white">Status</label>
                        <select name="status" id="status" class="form-select border-0 shadow-sm" required>
                            <option value="available">Available</option>
                            <option value="not_available">Not Available</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label text-white">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control border-0 shadow-sm"
                            placeholder="Enter description" required></textarea>
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <label for="image" class="form-label text-white">Image</label>
                        <input type="file" name="image" id="image" class="form-control border-0 shadow-sm"
                            required>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            ➕ Create Car
                        </button>
                        <a href="{{ route('cars.index') }}" class="btn btn-outline-light fw-semibold px-4">
                            ⬅ Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .form-control,
        .form-select {
            background-color: #F8FAFC;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3B82F6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }

        .btn-primary {
            background-color: #3B82F6;
            border-color: #3B82F6;
        }

        .btn-primary:hover {
            background-color: #2563EB;
            border-color: #2563EB;
        }
    </style>
@endsection
