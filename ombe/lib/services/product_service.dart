import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/product.dart';
import 'auth_service.dart';

class ProductService {
  final AuthService _authService = AuthService();

  Future<String> _getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('token') ?? '';
  }

  Future<List<Product>> getProducts({String? category}) async {
    String url = '${_authService.baseUrl}/products';
    if (category != null) {
      url += '?category=$category';
    }
    final response = await http.get(
      Uri.parse(url),
      headers: {'Accept': 'application/json'},
    );

    if (response.statusCode == 200) {
      final List<dynamic> data = jsonDecode(response.body);
      return data.map((json) => Product.fromJson(json)).toList();
    } else {
      throw Exception(
        'Failed to load products: ${response.statusCode} - ${response.body}',
      );
    }
  }

  Future<Map<String, dynamic>> createProduct(Product product) async {
    final token = await _getToken();
    final response = await http.post(
      Uri.parse('${_authService.baseUrl}/products'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
      body: jsonEncode(product.toJson()),
    );

    if (response.statusCode == 201) {
      return {'success': true};
    } else {
      return {
        'success': false,
        'message': '${response.statusCode}: ${response.body}',
      };
    }
  }

  Future<Map<String, dynamic>> updateProduct(int id, Product product) async {
    final token = await _getToken();
    final response = await http.put(
      Uri.parse('${_authService.baseUrl}/products/$id'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
      body: jsonEncode(product.toJson()),
    );

    if (response.statusCode == 200) {
      return {'success': true};
    } else {
      return {
        'success': false,
        'message': '${response.statusCode}: ${response.body}',
      };
    }
  }

  Future<Map<String, dynamic>> deleteProduct(int id) async {
    final token = await _getToken();
    final response = await http.delete(
      Uri.parse('${_authService.baseUrl}/products/$id'),
      headers: {'Authorization': 'Bearer $token'},
    );

    if (response.statusCode == 204) {
      return {'success': true};
    } else {
      return {
        'success': false,
        'message': '${response.statusCode}: ${response.body}',
      };
    }
  }
}
