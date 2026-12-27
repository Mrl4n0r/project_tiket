// Model data order hasil pemesanan dari POST /api/v1/orders
class OrderModel {
  final int orderId;
  final int eventId;
  final int quantity;
  final double totalAmount;
  final String status; // 'pending' | 'paid'

  OrderModel({
    required this.orderId,
    required this.eventId,
    required this.quantity,
    required this.totalAmount,
    required this.status,
  });

  factory OrderModel.fromJson(Map<String, dynamic> json) => OrderModel(
        orderId: ((json['order_id'] ?? json['id']) as num).toInt(),
        eventId: (json['event_id'] as num).toInt(),
        quantity: (json['quantity'] as num).toInt(),
        totalAmount: (json['total_amount'] as num?)?.toDouble() ?? 0,
        status: json['status'] ?? 'pending',
      );

  bool get isPaid => status == 'paid';
}
