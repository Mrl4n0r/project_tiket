import 'package:dio/dio.dart';
import 'package:get/get.dart' hide Response;

import '../config/env.dart';
import '../storage/secure_storage.dart';
import '../../routes/app_routes.dart';

// Singleton Dio + interceptor auth & error (FR-01.4)
// Hanya ada satu konfigurasi HTTP client yang dipakai seluruh aplikasi
class DioClient {
  DioClient._();
  static final DioClient instance = DioClient._();

  final Dio dio = _buildDio();

  static Dio _buildDio() {
    final dio = Dio(BaseOptions(
      baseUrl: Env.baseUrl,
      connectTimeout: const Duration(seconds: 15),
      receiveTimeout: const Duration(seconds: 30),
      headers: {'Accept': 'application/json'},
    ));

    dio.interceptors.add(InterceptorsWrapper(
      onRequest: (options, handler) async {
        // Sisipkan Bearer token otomatis pada setiap request jika token tersedia
        final token = await SecureStorage().token;
        if (token != null && token.isNotEmpty) {
          options.headers['Authorization'] = 'Bearer $token';
        }
        handler.next(options);
      },
      onError: (e, handler) async {
        // 401 -> token kedaluwarsa: bersihkan sesi lokal & paksa kembali ke login
        // Pengecualian '/login' penting agar gagal login (password salah) tidak memicu redirect paksa
        if (e.response?.statusCode == 401 &&
            !e.requestOptions.path.contains('/login')) {
          await SecureStorage().clear();
          Get.offAllNamed(AppRoutes.login);
        }
        handler.next(e);
      },
    ));

    return dio;
  }
}
