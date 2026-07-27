<p><b>Mã đơn hàng:</b> {{ $order['code'] }}</p>
<p><b>Họ và tên:</b> {{ $order['name'] }}</p>
<p><b>Số điện thoại:</b> {{ $order['phone'] }}</p>
<p><b>Email:</b> {{ $order['email'] }}</p>
<p><b>Tỉnh/Thành phố:</b> {{ $order['city'] }}</p>
<p><b>Địa chỉ:</b> {{ $order['address'] }}</p>
<p><b>Tổng tiền:</b> {{ number_format($order['total'], 0, ',', '.') }}đ</p>
<p><b>Ghi chú:</b></p>
<p>{{ $order['note'] }}</p>