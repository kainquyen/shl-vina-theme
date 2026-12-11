# Homepage APLE Trading Thai

Homepage dùng `front-page.php` và các template part trong `template-parts/home/`. Chữ tiếng Anh và các thẻ ảnh tĩnh được viết trực tiếp trong template của từng section.

## Catalog và liên hệ

- `template-parts/home/products.php` lấy tên và liên kết của tối đa 10 sản phẩm đã publish từ CPT `shl_products`, theo ngày đăng giảm dần rồi theo ID giảm dần. Card sản phẩm hiện dùng khung ảnh trung tính.
- `inc/catalog.php` lấy các nhóm cấp cao có sản phẩm đã publish trong taxonomy `category`, ngoại trừ danh mục mặc định. Liên kết danh mục lọc CPT `shl_products` vì taxonomy hiện dùng chung với bài viết. Ảnh danh mục nằm trực tiếp trong `template-parts/home/categories.php`.
- Card mẫu được viết trong hai template catalog và dẫn đến phần liên hệ. Đường dẫn toàn bộ catalog hiện khi có archive của CPT hoặc trang catalog đã publish. Dùng filter `shl_vina_catalog_url` khi dự án có một trang catalog với đường dẫn riêng. Sửa thông tin liên hệ ngay trong `template-parts/home/contact.php` và `footer.php`.
- Header và footer dùng logo từ `assets/images/main logo.png`. Gán menu WordPress vào vị trí **Primary Menu**. Khi chưa gán menu, header hiển thị các liên kết đến các section trên homepage.

Nguồn nội dung mẫu và liên hệ gồm [website SHL Vina](https://shlvina.com/) và [trang dịch vụ](https://shlvina.com/vi/dich-vu/).

## Trang Contact

Trong WordPress Admin, tạo hoặc chỉnh sửa một Page, chọn template **Contact** và publish trang. Các CTA liên hệ mặc định sẽ lấy permalink của một trang đã publish dùng template này. Với menu WordPress tùy chỉnh, thêm chính trang Contact vào menu.

Template dùng thông tin liên hệ hiện có trong footer. Form kiểm tra dữ liệu trên trình duyệt và hiển thị kết quả kiểm tra. Có thể nối cấu hình gửi mail vào form ở bước sau.

## Logo đối tác

Đặt ảnh trong `assets/images/partners/` rồi cập nhật tên công ty và tên file đã duyệt trong `inc/partners.php`. Homepage và About cùng dùng thứ tự này. Khi không có logo hợp lệ, cả hai trang tự ẩn section.

## Trang About

Trong **Pages**, chọn **About SHL Vina** cho trang giới thiệu hoặc bản dịch tương ứng. Tên Page xuất hiện phía trên H1. Nội dung editor thay đoạn giới thiệu về nguồn gốc công ty. Ảnh đại diện và chú thích trong Media Library thay ảnh dây chuyền cùng chú thích mẫu ở đầu trang. Nội dung EN/VI, ảnh kỹ sư, cụm ảnh vật liệu và CTA nằm trong `template-about.php`. Template dùng locale giao diện tiếng Việt hoặc mặc định tiếng Anh.

Menu mặc định tìm trang đã xuất bản theo template. Với menu tự tạo, thêm Page trực tiếp. CTA sản phẩm ưu tiên URL catalog theo cấu hình của theme, sau đó đến phần danh mục trên homepage.

## Ảnh minh họa

Ảnh tạm được tạo bằng OpenAI ImageGen cho đợt triển khai này. Chúng minh họa bối cảnh sản xuất thông thường. Khi thay tệp trong `assets/images/`, cập nhật `src`, `srcset`, `width` và `height` ngay trong template tương ứng. Tệp `-small.webp` là biến thể nhẹ hơn. Các tệp hero `-mobile.webp` được cắt dọc riêng cho khung hẹp.

| Tệp | Vị trí và chủ đề minh họa |
| --- | --- |
| `factory.webp` | Hero 1, nhà máy lắp ráp với ánh đèn trên kết cấu thép |
| `production.webp` | Hero 2, dây chuyền kim loại và cánh tay robot |
| `components.webp` | Hero 3, cận cảnh linh kiện gia công và PCB |
| `engineer.webp` | Giới thiệu, kỹ sư kiểm tra thiết bị lắp ráp |
| `line.webp` | Dải ảnh, dây chuyền lắp ráp điện tử |
| `dow-silicone.webp`, `henkel.webp`, `loctite.webp`, `solder.webp`, `uv-curing.webp` | Danh mục, cận cảnh vật liệu kết dính, hàn và thiết bị UV |

Font Fraunces 500 và Be Vietnam Pro 400/600 được self-host từ Fontsource. Giấy phép font nằm trong `assets/build/fonts/`.

## Build và preview

Chạy trong thư mục theme bằng Node.js 24 và npm.

```sh
npm ci
npm run dev
npm run build
```

`dev` theo dõi CSS và JavaScript. Khi chuẩn bị bản phát hành, dừng `dev` rồi chạy `build` để thu gọn asset. Tailwind CSS dùng cấu hình CSS-first trong `assets/src/theme.css`, quét PHP, template part và JavaScript. Sửa bố cục và giao diện bằng utility Tailwind trong thuộc tính `class` của template. CSS entry khai báo token, hiệu ứng ảnh và các quy tắc cần cho WordPress hoặc Splide. Khi đóng gói cho cPanel, giữ `assets/build/` và `assets/images/`. WordPress dùng các tệp đã build trực tiếp.

Splide đọc danh sách slide từ HTML. Nút hero đổi trạng thái autoplay và carousel nội dung dùng chung cấu hình responsive. Lenis dùng GSAP ticker duy nhất và đồng bộ ScrollTrigger ở thiết bị có con trỏ chính xác. Cuộn cảm ứng và reduced motion dùng cuộn native.

