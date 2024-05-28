<form id="undo_fulfillment_form_{{ $orderDetail->id }}">
    <input type="hidden" name="product_id" value="{{ $orderDetail->product->id }}">
    <input type="hidden" name="order_id" value="{{ $order->id }}">
    <input type="hidden" name="variation" value="{{ $orderDetail->variation }}">
    <input type="hidden" name="uid" value="{{ $orderDetail->stock_adjustment_uid }}">
    @csrf
</form>