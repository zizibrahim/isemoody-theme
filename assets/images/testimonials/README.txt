Customer testimonial avatars
============================
Add customer photos here (e.g. maria.jpg, liis.jpg, anna.jpg, kadri.jpg).

Then in the theme, edit: wp-content/themes/isemoody-theme/front-page.php
In the $testimonials array, set the 'image' key for each person, e.g.:
  'image' => get_stylesheet_directory_uri() . '/assets/images/testimonials/maria.jpg',

If 'image' is empty, the grey placeholder is shown.
