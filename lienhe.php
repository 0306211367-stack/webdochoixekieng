<?php
session_start();
$is_homepage = false;
require_once('components/header.php');
?>

<div class="container" style="max-width: 600px; margin: 50px auto;">
  <h2>Liên hệ Shop Xe Kiểng Hoàng Lam</h2>
  <p>Nếu bạn có bất kỳ thắc mắc nào, vui lòng điền vào form bên dưới. Chúng tôi sẽ phản hồi sớm nhất!</p>

  <form action="send_contact.php" method="POST">
    <div style="margin-bottom: 15px;">
      <label for="name">Họ và tên:</label>
      <input type="text" id="name" name="name" required style="width: 100%; padding: 8px;">
    </div>

    <div style="margin-bottom: 15px;">
      <label for="email">Email của bạn:</label>
      <input type="email" id="email" name="email" required style="width: 100%; padding: 8px;">
    </div>

    <div style="margin-bottom: 15px;">
      <label for="message">Nội dung:</label>
      <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 8px;"></textarea>
    </div>

    <button type="submit" style="padding: 10px 20px;">Gửi liên hệ</button>
  </form>
</div>

<?php include('components/footer.php'); ?>