@extends('layout.app')

@section('title', 'แก้ไขสินค้า')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">รหัสสินค้า #{{ $products->id }}</p>
            <h1>แก้ไขสินค้า</h1>
        </div>
    </section>

    <section class="form-card">
        <form action="{{ route('products.update', $products) }}" method="post" class="product-form">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">ชื่อสินค้า</label>
                    <input id="name" type="text" name="name" value="{{ $products->name }}" required>
                </div>

                <div class="form-group">
                    <label for="price">ราคา (บาท)</label>
                    <input id="price" type="number" name="price" step="0.01" min="0"
                           value="{{ $products->price }}" required>
                </div>

                <div class="form-group form-group-full">
                    <label for="desc">รายละเอียด</label>
                    <textarea id="desc" name="desc" rows="4">{{ $products->desc }}</textarea>
                </div>

                <div class="form-group form-group-full">
                    <label for="image">ลิงก์ภาพสินค้า</label>
                    <input id="image" type="text" name="image" value="{{ $products->image }}">
                </div>
            </div>

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('products.index') }}">ยกเลิก</a>
                <button class="button button-primary" type="submit">บันทึกการแก้ไข</button>
            </div>
        </form>
    </section>

@endsection
