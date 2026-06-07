@push('scripts')
<script>
    // Vanilla JavaScript, tidak perlu jQuery
    function showOrderDetail(id) {
        var modal = document.getElementById('orderModal');
        var content = document.getElementById('orderDetailContent');
        
        if (modal) {
            modal.classList.add('active');
            content.innerHTML = 'Loading...';
            
            fetch('/admin/orders/' + id)
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    var html = '<p><strong>Order ID:</strong> ' + (data.order_id || '') + '</p>' +
                        '<p><strong>Customer Name:</strong> ' + (data.customer_nama || 'Guest') + '</p>' +
                        '<p><strong>Phone:</strong> ' + (data.customer_phone || '-') + '</p>' +
                        '<p><strong>Product:</strong> ' + (data.produk_nama || '') + '</p>' +
                        '<p><strong>Color:</strong> ' + (data.warna || '-') + '</p>' +
                        '<p><strong>Size:</strong> ' + (data.ukuran || '-') + '</p>' +
                        '<p><strong>Quantity:</strong> ' + (data.jumlah || 0) + '</p>' +
                        '<p><strong>Unit Price:</strong> Rp ' + (data.harga_satuan || 0).toLocaleString('id-ID') + '</p>' +
                        '<p><strong>Total:</strong> Rp ' + (data.total || 0).toLocaleString('id-ID') + '</p>' +
                        '<p><strong>Note:</strong> ' + (data.catatan || '-') + '</p>' +
                        '<p><strong>Status:</strong> ' + (data.status || '') + '</p>' +
                        '<p><strong>Date:</strong> ' + (data.created_at ? new Date(data.created_at).toLocaleDateString('id-ID') : '') + '</p>';
                    content.innerHTML = html;
                })
                .catch(function(error) {
                    content.innerHTML = '<p style="color:red;">Error loading order details</p>';
                    console.error('Error:', error);
                });
        }
    }
    
    function closeOrderModal() {
        var modal = document.getElementById('orderModal');
        if (modal) {
            modal.classList.remove('active');
        }
    }
</script>
@endpush