document.addEventListener('DOMContentLoaded', () => {
  const orderButtons = document.querySelectorAll('.menu_btn');
  const cartItems = document.getElementById('cart-items');

  orderButtons.forEach(button => {
      button.addEventListener('click', (event) => {
          event.preventDefault();
          const menuCard = event.target.closest('.menu_card');
          const itemName = menuCard.dataset.name;
          const itemPrice = menuCard.dataset.price;
          const itemImage = menuCard.dataset.image;
          addItemToCart(itemName, itemPrice, itemImage);
      });
  });

  function addItemToCart(name, price, image) {
      let existingCartItem = document.querySelector(`[data-cart-item="${name}"]`);
      if (existingCartItem) {
          let quantityElement = existingCartItem.querySelector('.quantity span');
          quantityElement.textContent = parseInt(quantityElement.textContent) + 1;
      } else {
          const listItem = document.createElement('li');
          listItem.classList.add('cart-item');
          listItem.dataset.cartItem = name;

          const itemText = document.createElement('span');
          itemText.textContent = `${name} - LKR ${price}`;

          const itemImageElem = document.createElement('img');
          itemImageElem.src = image;

          const quantityContainer = document.createElement('div');
          quantityContainer.classList.add('quantity');

          const decrementButton = document.createElement('button');
          decrementButton.textContent = '-';
          decrementButton.addEventListener('click', () => {
              let quantityElement = listItem.querySelector('.quantity span');
              let quantity = parseInt(quantityElement.textContent);
              if (quantity > 1) {
                  quantityElement.textContent = quantity - 1;
              } else {
                  listItem.remove();
              }
          });

          const quantitySpan = document.createElement('span');
          quantitySpan.textContent = 1;

          const incrementButton = document.createElement('button');
          incrementButton.textContent = '+';
          incrementButton.addEventListener('click', () => {
              let quantityElement = listItem.querySelector('.quantity span');
              quantityElement.textContent = parseInt(quantityElement.textContent) + 1;
          });

          const deleteButton = document.createElement('button');
          deleteButton.textContent = 'Delete';
          deleteButton.classList.add('delete');
          deleteButton.addEventListener('click', () => {
              listItem.remove();
          });

          quantityContainer.appendChild(decrementButton);
          quantityContainer.appendChild(quantitySpan);
          quantityContainer.appendChild(incrementButton);

          listItem.appendChild(itemImageElem);
          listItem.appendChild(itemText);
          listItem.appendChild(quantityContainer);
          listItem.appendChild(deleteButton);
          cartItems.appendChild(listItem);
      }
  }
});