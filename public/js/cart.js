document.getElementById('open-cart').addEventListener('click', function(e){
    e.preventDefault();
    document.getElementById('cart-sidebar').classList.add('active');
  });
  
  document.getElementById('close-cart').addEventListener('click', function(){
    document.getElementById('cart-sidebar').classList.remove('active');
  });
  