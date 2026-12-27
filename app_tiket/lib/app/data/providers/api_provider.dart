import 'package:dio/dio.dart';

import '../models/event_model.dart';
import '../models/order_model.dart';
import '../models/user_model.dart';
import '../../core/network/dio_client.dart';

// Hasil login: token autentikasi + data user
class LoginResult {
  final String token;
  final UserModel user;
  LoginResult({required this.token, required this.user});
}

// Hasil validasi tiket (disiapkan sejak Pertemuan 1; dipakai untuk sukses & gagal/422)
class ValidationResult {
  final bool valid;
  final String message;
  final String? buyerName;
  final String? eventTitle;
  final String? checkedInAt;
  final String? usedAt;

  ValidationResult({
    required this.valid,
    required this.message,
    this.buyerName,
    this.eventTitle,
    this.checkedInAt,
    this.usedAt,
  });
}

// Remote provider: semua komunikasi ke REST API terpusat di sini
// Parameter `dio` opsional agar bisa di-inject mock Dio saat unit test
class ApiProvider {
  final Dio _dio;
  ApiProvider({Dio? dio}) : _dio = dio ?? DioClient.instance.dio;

  // Request POST /api/v1/login untuk autentikasi email & password
  Future<LoginResult> login(String email, String password) async {
    final res = await _dio.post(
      '/api/v1/login',
      data: {'email': email, 'password': password},
    );
    return LoginResult(
      token: res.data['token'],
      user: UserModel.fromJson(res.data['user']),
    );
  }

  // Cabut token di server — token yang sedang dipakai tidak bisa digunakan lagi
  Future<void> logout() async {
    await _dio.post('/api/v1/logout');
  }

  // Pertemuan 2: Ambil katalog event (opsional filter pencarian)
  Future<List<EventModel>> getEvents({String? search}) async {
    final res = await _dio.get(
      '/api/v1/events',
      queryParameters: (search != null && search.trim().isNotEmpty)
          ? {'search': search.trim()}
          : null,
    );
    final list = (res.data['data'] as List<dynamic>? ?? []);
    return list
        .map((e) => EventModel.fromJson(Map<String, dynamic>.from(e)))
        .toList();
  }

  // Pertemuan 2: Buat pesanan tiket baru (status awal: pending)
  Future<OrderModel> createOrder({
    required int eventId,
    required int quantity,
  }) async {
    final res = await _dio.post('/api/v1/orders', data: {
      'event_id': eventId,
      'quantity': quantity,
    });
    return OrderModel.fromJson(Map<String, dynamic>.from(res.data['data']));
  }

  // Pertemuan 2: Upload bukti bayar (multipart field: payment_proof)
  Future<Map<String, dynamic>> payOrder({
    required int orderId,
    required String filePath,
  }) async {
    final formData = FormData.fromMap({
      'payment_proof': await MultipartFile.fromFile(filePath),
    });
    final res = await _dio.post(
      '/api/v1/orders/$orderId/pay',
      data: formData,
    );
    return Map<String, dynamic>.from(res.data['data'] ?? {});
  }
}
