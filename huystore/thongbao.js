  function muaHangThanhCong() {
    alert("✅ ĐÃ MUA HÀNG THÀNH CÔNG! Cảm ơn bạn đã mua sắm tại H&M Store.");
  }
    window.addEventListener('scroll', function () {
  const navbar = document.getElementById('mainNavbar');
  if (window.scrollY > 50) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});
  document.addEventListener('DOMContentLoaded', () => {
    const reviewForm = document.querySelector('form');
    
    reviewForm.addEventListener('submit', function (e) {
      e.preventDefault(); // Ngăn trang reload

      const reviewText = document.getElementById('review').value.trim();

      if (reviewText === '') {
        alert('Vui lòng nhập nội dung đánh giá!');
      } else {
        alert('Cảm ơn bạn đã gửi đánh giá!');
        reviewForm.reset(); // Xóa nội dung sau khi gửi
      }
    });
  });