---
title: "Tìm kiếm, sắp xếp và phân trang danh sách người dùng"
template: prd-epic
version: 1.1.0
status: final
created: "2026-12-03"
updated: "2026-12-03"
sources:
  - ../../../app/controllers/home.php
  - ../../../app/views/home/index.php
  - ../../../app/models/user.php
  - ../../../app/core/App.php
  - ../../../app/database.php
---

# Tìm kiếm, sắp xếp và phân trang danh sách người dùng

## Table of Contents

- [Context](#context) — mục tiêu, phạm vi và cách đo thành công.
- [Journeys and flows](#journeys-and-flows) — luồng admin sử dụng danh sách.
- [Requirements](#requirements) — hành vi có thể kiểm chứng.
- [Rules, edge cases and failure modes](#rules-edge-cases-and-failure-modes) — dữ liệu rỗng, lỗi và biên.
- [Instrumentation](#instrumentation) — cách xác nhận tính năng đạt mục tiêu.
- [Chunky story slice map](#chunky-story-slice-map) — chia nhỏ phạm vi epic.
- [Open questions](#open-questions) — quyết định còn chờ.

## Context

Admin dùng hệ thống demo để thử nghiệm chức năng. Cơ sở dữ liệu hiện đã có hơn 10 người dùng.

Mary và admin đã thống nhất phạm vi ban đầu:

- Tìm kiếm một phần theo username hoặc email.
- Sắp xếp theo ID, tên hoặc email theo cả hai chiều.
- Hiển thị mặc định 10 người dùng mỗi trang.
- Giữ điều kiện tìm kiếm và sắp xếp khi chuyển trang.
- Hiển thị số kết quả và trạng thái khi không có kết quả.

Parent PRD: không có; đây là epic độc lập.
Mục tiêu kiểm chứng: admin có thể thử và xác nhận tìm kiếm, sắp xếp, phân trang trên dữ liệu demo có hơn 10 người dùng.
Ngoài phạm vi: đăng nhập và gia cố bảo mật.

## Journeys and flows

### UJ-1 — Admin kiểm thử danh sách người dùng

Admin mở danh sách người dùng hiện có khi cơ sở dữ liệu demo đã có hơn 10 người dùng.

1. Admin tìm một phần username hoặc email và thấy các dòng khớp, khoảng kết quả và tổng số; từ khóa không khớp nào sẽ hiện trạng thái rỗng. (FR-1, FR-2, FR-6)
2. Admin sắp xếp theo ID, tên hoặc email theo một trong hai chiều. (FR-3)
3. Admin chuyển qua các trang, mỗi trang 10 người dùng, trong khi tìm kiếm và sắp xếp vẫn được giữ. (FR-4, FR-5)
4. Admin xóa từ khóa để quay lại danh sách đầy đủ. (FR-2)

Giá trị đạt được khi admin có thể trình diễn cả ba chức năng trên dữ liệu hiện có.
Tìm kiếm dùng một ô chung cho username/email với nút gửi; xóa từ khóa sẽ hiện lại danh sách đầy đủ.

## Requirements

- **FR-1 — Tìm theo username hoặc email:** “Admin có thể tìm bằng một phần username hoặc email trong một ô chung. Tìm kiếm không phân biệt chữ hoa/thường và chỉ hiện các dòng khớp.”
- **FR-2 — Xóa tìm kiếm và trạng thái rỗng:** “Admin có thể gửi từ khóa trống để hiện toàn bộ danh sách. Nếu không có dòng nào khớp, hệ thống hiện trạng thái rỗng và tổng số 0.”
- **FR-3 — Sắp xếp danh sách:** “Admin có thể sắp xếp kết quả theo ID, tên hoặc email theo chiều tăng hoặc giảm; các dòng hiển thị tuân theo thứ tự đã chọn. Khi mở danh sách lần đầu, thứ tự mặc định là ID tăng dần.”
- **FR-4 — Phân trang:** “Admin có thể duyệt danh sách theo từng trang gồm tối đa 10 người dùng.”
- **FR-5 — Giữ trạng thái danh sách:** “Khi admin chuyển trang, hệ thống giữ tìm kiếm và sắp xếp đang chọn. Khi admin gửi tìm kiếm mới, hệ thống chuyển về trang đầu.”
- **FR-6 — Hiện khoảng và tổng kết quả:** “Admin có thể thấy khoảng dòng hiện tại và tổng số dòng của tập kết quả.”
- **FR-7 — Xử lý tham số không hợp lệ:** “Khi admin mở danh sách bằng số trang không hợp lệ, hệ thống mở trang đầu; khi thứ tự sắp xếp không hợp lệ, hệ thống dùng ID tăng dần.”

## Rules, edge cases and failure modes

| Trường hợp | Hành vi đã duyệt |
|---|---|
| Từ khóa trống | Hiển thị toàn bộ người dùng. |
| Không tìm thấy kết quả | Hiển thị thông báo rỗng và tổng số 0. |
| Tìm kiếm khi đang ở trang sau | Quay về trang đầu tiên của kết quả mới. |
| Khác biệt chữ hoa/thường | Tìm kiếm không phân biệt hoa/thường. |
| Tham số trang hoặc sắp xếp không hợp lệ (FR-7) | Dùng trang đầu và sắp xếp mặc định theo ID tăng dần. |

Admin đã duyệt các hành vi trong bảng trên.

## Instrumentation

- **Chỉ số đạt:** 100% mục kiểm thử thủ công tương ứng FR-1 đến FR-7 được admin xác nhận trên bộ dữ liệu demo có hơn 10 người dùng.
- **Cách ghi nhận:** Admin đánh dấu đạt/không đạt cho từng mục tìm kiếm, trạng thái rỗng, sắp xếp, phân trang, giữ trạng thái, khoảng kết quả và tham số không hợp lệ.
Không cần telemetry hoặc log kiểm thử tự động trong ứng dụng.

## Chunky story slice map

### Story — Admin kiểm thử các điều khiển danh sách user

**Kết quả:** Admin có thể kiểm chứng tìm kiếm, sắp xếp và phân trang trong một luồng hoàn chỉnh trên dữ liệu demo hiện có.

**Journey:** UJ-1, các bước 1–4.

**100% FR Coverage Matrix**

| Yêu cầu | Story sở hữu |
|---|---|
| FR-1 — Tìm theo tên hoặc email | Admin kiểm thử các điều khiển danh sách user |
| FR-2 — Xóa tìm kiếm và trạng thái rỗng | Admin kiểm thử các điều khiển danh sách user |
| FR-3 — Sắp xếp danh sách | Admin kiểm thử các điều khiển danh sách user |
| FR-4 — Phân trang | Admin kiểm thử các điều khiển danh sách user |
| FR-5 — Giữ trạng thái danh sách | Admin kiểm thử các điều khiển danh sách user |
| FR-6 — Hiện khoảng và tổng kết quả | Admin kiểm thử các điều khiển danh sách user |
| FR-7 — Xử lý tham số không hợp lệ | Admin kiểm thử các điều khiển danh sách user |
| Checklist thủ công 100% đạt trên dữ liệu có hơn 10 user | Admin kiểm thử các điều khiển danh sách user |

Không có FR hoặc phép đo nào bị bỏ sót.

## Open questions
Không còn câu hỏi sản phẩm cần quyết định trong phạm vi PRD này.
