import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:image_picker/image_picker.dart';

import '../../data/models/event_model.dart';
import '../../data/models/order_model.dart';
import '../../data/providers/api_provider.dart';

// Controller alur pemesanan tiket & upload bukti pembayaran
class OrderController extends GetxController {
  final ApiProvider api;
  final ImagePicker _picker;
  late final EventModel event;

  OrderController({
    ApiProvider? api,
    ImagePicker? picker,
    EventModel? initialEvent,
  })  : api = api ?? ApiProvider(),
        _picker = picker ?? ImagePicker() {
    event = initialEvent ?? Get.arguments as EventModel;
  }

  final quantity = 1.obs;
  final isSubmitting = false.obs;
  final currentOrder = Rxn<OrderModel>();
  final pickedImagePath = RxnString();
  final isPaidSuccess = false.obs;
  final issuedTicketCount = 0.obs;

  double get totalPrice => event.price * quantity.value;

  void increment() {
    if (quantity.value < event.quotaRemaining) {
      quantity.value++;
    }
  }

  void decrement() {
    if (quantity.value > 1) {
      quantity.value--;
    }
  }

  // Langkah 1: Buat order baru -> POST /api/v1/orders
  Future<void> submitOrder() async {
    isSubmitting.value = true;
    try {
      final order = await api.createOrder(
        eventId: event.id,
        quantity: quantity.value,
      );
      currentOrder.value = order;
      Get.snackbar(
        'Pesanan Dibuat',
        'Order #${order.orderId} berhasil dibuat. Silakan unggah bukti pembayaran.',
        backgroundColor: Colors.indigo,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
      );
    } on DioException catch (e) {
      final msg = e.response?.data is Map
          ? e.response?.data['message']?.toString()
          : null;
      Get.snackbar(
        'Gagal Membuat Pesanan',
        msg ?? 'Tidak dapat terhubung ke server',
        backgroundColor: Colors.red.shade400,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
      );
    } catch (_) {
      Get.snackbar(
        'Gagal Membuat Pesanan',
        'Terjadi kesalahan tidak terduga',
        backgroundColor: Colors.red.shade400,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
      );
    } finally {
      isSubmitting.value = false;
    }
  }

  // Pilih gambar bukti bayar dari galeri atau kamera
  Future<void> pickPaymentProof(ImageSource source) async {
    try {
      final file = await _picker.pickImage(
        source: source,
        imageQuality: 80,
      );
      if (file != null) {
        pickedImagePath.value = file.path;
      }
    } catch (_) {
      Get.snackbar(
        'Gagal Memilih Gambar',
        'Pastikan izin galeri/kamera sudah diberikan',
        backgroundColor: Colors.red.shade400,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
      );
    }
  }

  // Langkah 2: Upload bukti bayar -> POST /api/v1/orders/{id}/pay
  Future<void> submitPayment() async {
    final order = currentOrder.value;
    final path = pickedImagePath.value;
    if (order == null || path == null || path.isEmpty) {
      Get.snackbar(
        'Bukti Bayar Kosong',
        'Pilih foto bukti transfer terlebih dahulu',
        snackPosition: SnackPosition.BOTTOM,
      );
      return;
    }

    isSubmitting.value = true;
    try {
      final data = await api.payOrder(orderId: order.orderId, filePath: path);
      final tickets = data['tickets'] as List<dynamic>? ?? [];
      issuedTicketCount.value = tickets.length;
      isPaidSuccess.value = true;
    } on DioException catch (e) {
      final msg = e.response?.data is Map
          ? e.response?.data['message']?.toString()
          : null;
      Get.snackbar(
        'Pembayaran Gagal',
        msg ?? 'Gagal mengunggah bukti pembayaran',
        backgroundColor: Colors.red.shade400,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
      );
    } catch (_) {
      Get.snackbar(
        'Pembayaran Gagal',
        'Terjadi kesalahan saat mengunggah bukti bayar',
        backgroundColor: Colors.red.shade400,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
      );
    } finally {
      isSubmitting.value = false;
    }
  }
}
