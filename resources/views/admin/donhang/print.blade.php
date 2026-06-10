<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Hóa đơn #{{ $order->id }}</title>

<style>
body{
    font-family: 'Segoe UI', sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:30px;
    color:#333;
}

.invoice{
    max-width:900px;
    margin:auto;
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
}

.invoice-header{
    background:linear-gradient(135deg,#005A9E,#0D7ADB);
    color:#fff;
    padding:30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.company-name{
    font-size:28px;
    font-weight:bold;
}

.invoice-title{
    text-align:right;
}

.invoice-title h2{
    margin:0;
    font-size:32px;
}

.invoice-body{
    padding:30px;
}

.info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
    margin-bottom:30px;
}

.info-box{
    background:#f8f9fa;
    border-radius:10px;
    padding:15px;
}

.info-box h5{
    margin:0 0 10px;
    color:#005A9E;
}

.info-box p{
    margin:6px 0;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table thead{
    background:#005A9E;
    color:#fff;
}

table th{
    padding:14px;
    text-align:center;
}

table td{
    padding:14px;
    border-bottom:1px solid #eee;
    text-align:center;
}

table tbody tr:hover{
    background:#fafafa;
}

.total-box{
    margin-top:25px;
    display:flex;
    justify-content:flex-end;
}

.total-content{
    min-width:300px;
    background:#f8f9fa;
    border-radius:10px;
    padding:20px;
}

.total-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.grand-total{
    border-top:2px solid #ddd;
    padding-top:10px;
    font-size:24px;
    font-weight:bold;
    color:#dc3545;
}

.footer-note{
    margin-top:40px;
    text-align:center;
    color:#777;
    font-size:14px;
}

.print-btn{
    position:fixed;
    top:20px;
    right:20px;
    background:#28a745;
    color:#fff;
    border:none;
    padding:12px 25px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.print-btn:hover{
    background:#218838;
}

@media print{
    body{
        background:#fff;
        padding:0;
    }

    .invoice{
        box-shadow:none;
        border-radius:0;
    }

    .print-btn{
        display:none;
    }
}
</style>
</head>

<body>

<button class="print-btn" onclick="window.print()">
    <i class="fa fa-print"></i> In hóa đơn
</button>

<div class="invoice">

    <div class="invoice-header">

        <div>
            <div class="company-name">TCLOCK</div>
            <div>Cửa hàng đồng hồ chính hãng</div>
        </div>

        <div class="invoice-title">
            <h2>HÓA ĐƠN</h2>
            <div>#TCLOCK-{{ $order->id }}</div>
        </div>

    </div>

    <div class="invoice-body">

        <div class="info-grid">

            <div class="info-box">
                <h5>Thông tin khách hàng</h5>
                <p><b>Họ tên:</b> {{ $order->hoten }}</p>
                <p><b>SĐT:</b> {{ $order->sdt }}</p>
                <p><b>Địa chỉ:</b> {{ $order->diachi }}</p>
            </div>

            <div class="info-box">
                <h5>Thông tin đơn hàng</h5>
                <p><b>Mã đơn:</b> #{{ $order->id }}</p>
                <p><b>Ngày đặt:</b> {{ $order->ngaydat }}</p>
                <p><b>Mã vận đơn:</b> {{ $order->mavandon ?: 'Chưa có' }}</p>
            </div>

        </div>

        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Sản phẩm</th>
                    <th>SL</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order->details as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product->tensanpham }}</td>
                    <td>{{ $item->soluong }}</td>
                    <td>{{ number_format($item->giaban) }}₫</td>
                    <td>{{ number_format($item->giaban * $item->soluong) }}₫</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box">
            <div class="total-content">

                <div class="total-row grand-total">
                    <span>Tổng thanh toán</span>
                    <span>{{ number_format($order->tongtien) }}₫</span>
                </div>

            </div>
        </div>

        <div class="footer-note">
            Cảm ơn quý khách đã mua sắm tại TCLOCK ❤️
        </div>

    </div>

</div>

<script>
window.onload = function(){
    window.print();
}
</script>

</body>
</html>