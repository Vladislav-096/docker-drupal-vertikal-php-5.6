<?php

/**
 * @file
 * Ajax shopping cart teaser block template file.
 *
 * If you want to change the structure of Cart Teaser then copy this file to
 * your theme's templates directory and make your changes. DO NOT change this
 * file.
 *
 * Available variables:
 * - $order: Order object for the current user.
 * - $quantity: Number of items present in the cart.
 * - $total: Array containing the total amount and default currency code used
 *   in the site.
 * Other variables:
 * - $total_amount: A formatted string that consists of the total amount and
 *   currency setting of AJAX Add to Cart. Placement of currency code or
 *   symbol is based on the Drupal currency setting.
 * - $cart_icon: Cart icon.
 * - $configuration['empty_cart_teaser_message']: Message to show if the cart
 *   is empty.
 * - $cart_link: Link in teaser block that takes you to cart page.
 *   is empty.
 */
?>
<?php if ($order && $quantity != 0) : ?>
    <a class="cart-link" href="/cart">
            <p class="title">Ваша корзина:</p>
            <p><span class="num"><?php print $quantity;?></span> шт. / <span class="cost"><?php print $total_amount; ?></span></p>
          </a>

<?php elseif ($quantity == 0 || !$order) : ?>
  <a class="cart-link" href="/cart">
            <p class="title">Ваша корзина:</p>
            <p><span class="num">0</span> шт. / <span class="cost">0 руб.</span></p>
          </a>
<?php endif; ?>
