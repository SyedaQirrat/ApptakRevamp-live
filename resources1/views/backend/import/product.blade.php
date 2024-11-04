@extends('frontend.layouts.app')
@section('content')
<style>
    .importproduct{
        margin-left: 10%;
    margin-bottom: 5%;
    margin-top: 2%;
    /* box-shadow: 5px 10px #aca7a7; */
    /* border: 2px solid; */
    width: 50%;
    box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
    transition: 0.3s;
    width: 40%;
    padding: 5%;
    background: white;
    }
    h3{
        font-size: 22px;
    font-weight: bold;
    }
</style>
<div class="importproduct">
     <h3>Categories Import</h3>
    <form method="post" action="{{ route('import.category.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><br><br>
    <h3>Customers Import</h3>
    <form method="post" action="{{ route('import.customers.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><br><br>
    <h3>Provinces Import</h3>
    <form method="post" action="{{ route('import.provinces.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><br><br>
<h3>Products Import</h3>
    <form method="post" action="{{ route('import.product.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><br><Br><br>
    <h3>Order Import</h3>
    <form method="post" action="{{ route('import.order.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><Br><Br>
    <h3>Order Head Import</h3>
    <form method="post" action="{{ route('import.orderhead.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><Br><Br>
    <h3>Order Details Import</h3>
    <form method="post" action="{{ route('import.orderdetails.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><Br><Br>
    <h3>Products Variations Import</h3>
    <form method="post" action="{{ route('product.attributes.import') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Submit</button>
    </form>
    <br><Br><Br>
    <h3>Product Images Mapping</h3>
    <form method="post" action="{{ route('product.images.mapping') }}" enctype="multipart/form-data">
        @csrf
        <button type="submit">Submit</button>
    </form>
    <br><Br><Br>
    <h3>Order Price Changes</h3>
    <form method="get" action="{{ route('orders.price.change') }}" enctype="multipart/form-data">
        <button type="submit">Submit</button>
    </form>
    <br><Br><Br>
    <h3>Product Meta Title Updation</h3>
    <form method="get" action="{{ route('product.meta.title') }}" enctype="multipart/form-data">
        <button type="submit">Submit</button>
    </form>
    <br><Br><Br>
    <h3>Category Meta Title Updation</h3>
    <form method="get" action="{{ route('category.meta.title') }}" enctype="multipart/form-data">
        <button type="submit">Submit</button>
    </form>
    
</div>
@endsection
