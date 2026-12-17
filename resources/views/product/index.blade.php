@extends('layout.app')

@section('title','รายการสินค้า')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">สินค้าทั้งหมด</p>
            <h1>รายการสินค้า</h1>
        </div>
        <a class="button button-primary" href="{{ route('product.create') }}">
            <span aria-hidden="true">＋</span> เพิ่มสินค้า
        </a>
    </section>

    <section class="product-panel">
        <div class="table-wrap">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>รหัส</th>
                        <th>สินค้า</th>
                        <th>ราคา</th>
                        <th>รายละเอียด</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $p)
                        <tr>
                            <td data-label="รหัส"><span class="id-badge">#{{ $p->id }}</span></td>
                            <td data-label="สินค้า">
                                <div class="product-cell">
                                    <img src="{{ $p->image }}" alt="{{ $p->name }}" class="product-thumb">
                                    <strong>{{ $p->name }}</strong>
                                </div>
                            </td>
                            <td data-label="ราคา"><span class="price">{{ number_format((float) $p->price, 2) }} บาท</span></td>
                            <td data-label="รายละเอียด"><span class="description">{{ $p->desc }}</span></td>
                            <td data-label="จัดการ">
                                <div class="action-row">
                                    <a class="button button-edit" href="{{ route('products.edit', $p) }}">แก้ไข</a>
                                    <a class="button button-delete" href="{{ route('products.delete', $p) }}"
                                       onclick="return confirm('ต้องการลบสินค้านี้หรือไม่?')">ลบ</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <span class="empty-icon">◇</span>
                                    <h2>ยังไม่มีสินค้า</h2>
                                    <p>เริ่มต้นด้วยการเพิ่มสินค้าชิ้นแรกของคุณ</p>
                                    <a class="button button-primary" href="{{ route('product.create') }}">เพิ่มสินค้า</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@endsection
