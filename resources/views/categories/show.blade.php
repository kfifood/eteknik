@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm me-2">
                                <i class="bi bi-arrow-left"></i>
                            </a>
                            <h5 class="mb-0">Category Details</h5>
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h3 class="text-primary">{{ $category->name }}</h3>
                            <p class="text-muted mb-2">
                                <i class="bi bi-info-circle"></i> 
                                {{ $category->description ?: 'No description provided' }}
                            </p>
                            <div class="d-flex gap-3">
                                <span class="badge bg-{{ $category->is_active ? 'success' : 'danger' }} fs-6">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="text-muted">
                                    <i class="bi bi-clock"></i> 
                                    Created: {{ $category->created_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h2 class="text-primary mb-0">{{ $category->items_count }}</h2>
                                    <small class="text-muted">Total Items</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($category->items_count > 0)
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3">Items in this Category</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Code</th>
                                            <th>Item Name</th>
                                            <th>Unit</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($category->items as $item)
                                        <tr>
                                            <td>{{ $item->code }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->unit->abbreviation }}</td>
                                            <td>
                                                <span class="badge bg-{{ $item->is_active ? 'success' : 'danger' }}">
                                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                        <p class="text-muted mt-2">No items found in this category</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection