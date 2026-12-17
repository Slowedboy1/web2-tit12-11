@extends('layout.app')

@section('title', 'เพิ่มสินค้าใหม่')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">สร้างรายการใหม่</p>
            <h1>เพิ่มสินค้า</h1>
        </div>
    </section>

    <section class="form-card">
        <form action="{{ route('product.store') }}" method="post" class="product-form">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">ชื่อสินค้า</label>
                    <input id="name" type="text" name="name" placeholder="เช่น กระเป๋าผ้า" required>
                </div>

                <div class="form-group">
                    <label for="price">ราคา (บาท)</label>
                    <input id="price" type="number" name="price" step="0.01" min="0" placeholder="0.00" required>
                </div>

                <div class="form-group form-group-full">
                    <label for="desc">รายละเอียด</label>
                    <textarea id="desc" name="desc" rows="4" placeholder="รายละเอียดสินค้า"></textarea>
                </div>

                <div class="form-group form-group-full">
                    <label for="image">ลิงก์ภาพสินค้า</label>
                    <input id="image" type="text" name="image" placeholder="https://example.com/product.jpg">
                </div>
            </div>

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('products.index') }}">ยกเลิก</a>
                <button class="button button-primary" type="submit">บันทึกสินค้า</button>
            </div>
        </form>
    </section>

@endsection
