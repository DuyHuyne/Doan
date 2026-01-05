// Khởi tạo giỏ hàng từ localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Cập nhật số lượng sản phẩm hiển thị trên icon
function updateCartCount() {
  const count = cart.reduce((sum, item) => sum + item.quantity, 0);
  const cartCount = document.getElementById('cartCount');
  if (cartCount) cartCount.textContent = count;
}

// Hàm thêm sản phẩm vào giỏ hàng
function addToCart(product) {
  const existing = cart.find(item => item.id === product.id);
  if (existing) {
    existing.quantity += 1;
  } else {
    cart.push({ ...product, quantity: 1 });
  }
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartCount();
}


document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp1');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 1,
        name: 'Chuột không dây',
        price: 350000
      };

      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp2');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 2,
        name: 'Bàn phím cơ',
        price: 1200000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp3');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 3,
        name: 'tay cầm chơi game',
        price: 650000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp4');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 4,
        name: 'tai nghe chụp tai',
        price: 950000 
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp5');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 5,
        name: 'loa bluetooth mini ',
        price: 700000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp6');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 6,
        name: 'cap sạc nhanh',
        price: 200000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp7');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 7,
        name: 'sạc dự phòng',
        price: 850000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp8');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 8,
        name: 'Giá đỡ điện thoại',
        price: 150000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp9');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 9,
        name: 'webcam HD',
        price: 950000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp10');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 10,
        name: 'USB 3.0 32GB',
        price: 250000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp11');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 11,
        name: 'Đèn LED USB',
        price: 180000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  const addBtn = document.getElementById('sp12');
  if (addBtn) {
    addBtn.addEventListener('click', () => {
      const product = {
        id: 12,
        name: 'Thẻ nhớ 64GB',
        price: 350000
      };
      addToCart(product);
      alert('Đã thêm vào giỏ hàng!');
    });
  }
});