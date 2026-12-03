@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Edit Subscription Plan</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('manager.subscription-plans.update', $plan) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Plan Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $plan->name) }}"
                           required>

                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $plan->description) }}</textarea>

                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (₹)</label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="{{ old('price', $plan->price) }}"
                           required>

                    @error('price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration (Days)</label>

                    <input type="number"
                           name="duration_days"
                           class="form-control"
                           min="1"
                           value="{{ old('duration_days', $plan->duration_days) }}"
                           required>

                    @error('duration_days')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select" required>
                        <option value="active"
                            {{ old('status', $plan->status) == 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="inactive"
                            {{ old('status', $plan->status) == 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Plan
                </button>

                <a href="{{ route('manager.subscription-plans.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
