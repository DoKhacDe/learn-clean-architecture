# Clean Architecture trong dự án này

## Mục tiêu

Dự án chia code theo **trách nhiệm** và **hướng phụ thuộc**, không chỉ chia theo loại file của framework.

```text
Infrastructure  --->  Application  --->  Domain
      |                     |                |
 HTTP, Eloquent       use case flow      business rules
 Laravel container    command/handler    entity/value object
```

Mũi tên có nghĩa là “được phép biết và import”. Domain nằm trong cùng nên không import Laravel, Eloquent, HTTP hay lớp Application. Application được biết Domain nhưng không biết Eloquent. Infrastructure được biết cả Application và Domain để nối hệ thống với thế giới bên ngoài.

## Cấu trúc Product

```text
app/
├── Domain/Product/
│   ├── Entities/Product.php
│   ├── Exceptions/DuplicateProductName.php
│   ├── Repositories/ProductRepository.php
│   └── ValueObjects/{ProductId,ProductName,Money}.php
├── Application/Product/
│   ├── Commands/CreateProductCommand.php
│   ├── DTOs/ProductData.php
│   └── Handlers/CreateProductHandler.php
└── Infrastructure/
    ├── Http/
    │   ├── Controllers/ProductController.php
    │   └── Requests/CreateProductRequest.php
    └── Persistence/Eloquent/
        ├── Models/ProductModel.php
        └── Repositories/EloquentProductRepository.php
```

## Luồng tạo Product

1. Client gửi `POST /api/products`.
2. `CreateProductRequest` kiểm tra dữ liệu ở biên HTTP: field bắt buộc, kiểu dữ liệu và kích thước cơ bản.
3. `ProductController` chuyển dữ liệu HTTP thành `CreateProductCommand`. Từ đây use case không còn phụ thuộc Request của Laravel.
4. Laravel tạo `CreateProductHandler` và inject `ProductRepository`.
5. `CreateProductHandler` chuyển primitive thành `ProductName`, `Money`, tạo `Product`, kiểm tra tên trùng và yêu cầu repository lưu dữ liệu.
6. `EloquentProductRepository` chuyển Entity thành các cột database và dùng `ProductModel` để ghi SQLite.
7. Handler trả `ProductData`; Controller chuyển nó thành JSON HTTP `201`.

## Vai trò từng khái niệm

### Entity

`Product` có danh tính (`ProductId`) và biểu diễn một đối tượng nghiệp vụ tồn tại theo thời gian. Entity giữ trạng thái và hành vi nghiệp vụ của chính nó. Khi thêm chức năng đổi giá, quy tắc đổi giá nên nằm trong Entity thay vì Controller hay Eloquent Model.

### Value Object

`ProductName` và `Money` không có danh tính riêng. Chúng được xác định hoàn toàn bằng giá trị và không thể được tạo ở trạng thái sai. Vì vậy, sau khi đã có một instance `Money`, phần còn lại của chương trình không cần kiểm tra lại giá âm hay mã tiền tệ sai định dạng.

### Command

`CreateProductCommand` mô tả **ý định** thực hiện một hành động. Nó là dữ liệu đầu vào của use case, không chứa HTTP Request, không gọi database và không chứa quy trình xử lý.

### Handler / Use case

`CreateProductHandler` điều phối một kịch bản nghiệp vụ duy nhất: chuẩn hóa thành Value Object, kiểm tra tên trùng, tạo Entity, lưu và trả kết quả. Handler quyết định thứ tự công việc; Entity và Value Object bảo vệ quy tắc nội tại.

### Repository interface và implementation

`ProductRepository` là port do lớp trong định nghĩa. `EloquentProductRepository` là adapter ở lớp ngoài. Application gọi abstraction, còn Laravel container chọn implementation tại runtime trong `AppServiceProvider`.

Nhờ vậy, unit test của Handler dùng `InMemoryProductRepository`, chạy không cần Laravel hay database. Đây là lợi ích thực tế của Dependency Inversion, không chỉ là đổi tên thư mục.

## Validation ở đâu?

- HTTP format như field bắt buộc, JSON phải là integer: Infrastructure request.
- Bất biến luôn đúng như tên dài 3–100 ký tự, giá không âm: Domain Value Object/Entity.
- Quy tắc cần phối hợp nhiều đối tượng hay I/O như tên Product không được trùng: Application Handler gọi Domain repository port.
- Ràng buộc unique trong migration là lớp bảo vệ cuối cùng cho tính toàn vẹn và tranh chấp đồng thời, không thay thế quy tắc Application.

## Thử API

```bash
php artisan migrate
php artisan serve
```

```bash
curl -X POST http://127.0.0.1:8000/api/products \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"Clean Architecture Book","price_amount":250000,"currency":"VND"}'
```

Chạy kiểm thử:

```bash
php artisan test
```
