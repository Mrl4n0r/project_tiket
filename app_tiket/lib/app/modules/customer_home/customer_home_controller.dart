import 'package:dio/dio.dart';
import 'package:get/get.dart';

import '../../data/models/event_model.dart';
import '../../data/providers/api_provider.dart';
import '../../routes/app_routes.dart';

// Controller halaman utama customer: memuat katalog event & fitur pencarian
class CustomerHomeController extends GetxController {
  final ApiProvider api;

  CustomerHomeController({ApiProvider? api}) : api = api ?? ApiProvider();

  final events = <EventModel>[].obs;
  final isLoading = false.obs;
  final errorMessage = RxnString();
  final searchQuery = ''.obs;

  @override
  void onInit() {
    super.onInit();
    // Debounce pencarian agar tidak memanggil API di setiap ketikan karakter
    debounce(
      searchQuery,
      (_) => fetchEvents(),
      time: const Duration(milliseconds: 400),
    );
    fetchEvents();
  }

  Future<void> fetchEvents() async {
    isLoading.value = true;
    errorMessage.value = null;
    try {
      events.value = await api.getEvents(search: searchQuery.value);
    } on DioException catch (e) {
      final msg = e.response?.data is Map
          ? e.response?.data['message']?.toString()
          : null;
      errorMessage.value = msg ?? 'Gagal memuat daftar event. Periksa koneksi server.';
    } catch (_) {
      errorMessage.value = 'Terjadi kesalahan saat memuat daftar event.';
    } finally {
      isLoading.value = false;
    }
  }

  // Buka halaman pemesanan; jika transaksi selesai, refresh katalog agar sisa kuota terbarui
  Future<void> openOrder(EventModel event) async {
    final updated = await Get.toNamed(AppRoutes.order, arguments: event);
    if (updated == true) {
      fetchEvents();
    }
  }
}
