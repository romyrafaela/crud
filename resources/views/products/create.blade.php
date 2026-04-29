<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="w-50 shadow p-4 bg-white rounded">

        <h2 class="text-center mb-4">Add Product</h2>

        <form action="/products" method="POST">
            @csrf

            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter product name">
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price" class="form-control" placeholder="Enter price">
            </div>

            <div class="d-flex justify-content-between">
                <a href="/products" class="btn btn-secondary">Back</a>
                <button type="submit" class="btn btn-success">Save</button>
            </div>

        </form>
    </div>
</div>