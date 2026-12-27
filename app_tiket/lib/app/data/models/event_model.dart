// Model data event dari endpoint GET /api/v1/events
class EventModel {
  final int id;
  final String title;
  final String description;
  final String eventDate;
  final String location;
  final double price;
  final int quota;
  final int quotaRemaining;

  EventModel({
    required this.id,
    required this.title,
    required this.description,
    required this.eventDate,
    required this.location,
    required this.price,
    required this.quota,
    required this.quotaRemaining,
  });

  factory EventModel.fromJson(Map<String, dynamic> json) => EventModel(
        id: (json['id'] as num).toInt(),
        title: json['title'] ?? '',
        description: json['description'] ?? '',
        eventDate: json['event_date'] ?? '',
        location: json['location'] ?? '',
        price: (json['price'] as num?)?.toDouble() ?? 0,
        quota: (json['quota'] as num?)?.toInt() ?? 0,
        quotaRemaining: (json['quota_remaining'] as num?)?.toInt() ?? 0,
      );

  bool get isSoldOut => quotaRemaining <= 0;
}
