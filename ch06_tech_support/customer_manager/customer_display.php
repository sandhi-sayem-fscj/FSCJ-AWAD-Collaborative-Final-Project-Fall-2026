<?php
include '../view/header.php';

$countries = [
    'US' => 'United States', 'CA' => 'Canada', 'MX' => 'Mexico',
    'GB' => 'United Kingdom', 'FR' => 'France', 'DE' => 'Germany',
    'ES' => 'Spain'
];
?>
<main>

    <!-- display a table of customer information -->
    <h2>View/Update Customer</h2>
    <form class="format" action="." method="post" id="aligned">
        <input type="hidden" name="action" value="update_customer">
        <input type="hidden" name="customer_id" 
               value="<?php echo htmlspecialchars($customer['customerID']); ?>">

        <label>First Name:</label>
        <input type="text" name="first_name" 
               value="<?php echo htmlspecialchars($customer['firstName']); ?>">
        <?php echo $fields->getField('first_name')->getHTML(); ?><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" 
               value="<?php echo htmlspecialchars($customer['lastName']); ?>">
        <?php echo $fields->getField('last_name')->getHTML(); ?><br>

        <label>Address:</label>
        <input style="width: 170px;" type="text" name="address" 
               value="<?php echo htmlspecialchars($customer['address']); ?>" 
               size="50">
        <?php echo $fields->getField('address')->getHTML(); ?><br>

        <label>City:</label>
        <input type="text" name="city" 
               value="<?php echo htmlspecialchars($customer['city']); ?>">
        <?php echo $fields->getField('city')->getHTML(); ?><br>

        <label>State:</label>
        <input type="text" name="state" 
               value="<?php echo htmlspecialchars($customer['state']); ?>">
        <?php echo $fields->getField('state')->getHTML(); ?><br>

        <label>Postal Code:</label>
        <input type="text" name="postal_code" 
               value="<?php echo htmlspecialchars($customer['postalCode']); ?>">
        <?php echo $fields->getField('postal_code')->getHTML(); ?><br>

        <label>Country:</label>
        <select name="country_code">
            <?php foreach ($countries as $code => $name) : ?>
                <option value="<?php echo $code; ?>"<?php
                    if ($customer['countryCode'] === $code) { echo ' selected'; }
                ?>><?php echo $name; ?></option>
            <?php endforeach; ?>
        </select><br>

        <label>Phone:</label>
        <input type="text" name="phone" 
               value="<?php echo htmlspecialchars($customer['phone']); ?>">
        <?php echo $fields->getField('phone')->getHTML(); ?><br>

        <label>Email:</label>
        <input style="width: 170px;" type="text" name="email" 
               value="<?php echo htmlspecialchars($customer['email']); ?>" 
               size="50">
        <?php echo $fields->getField('email')->getHTML(); ?><br>

        <label>Password:</label>
        <input type="text" name="password" 
               value="<?php echo htmlspecialchars($customer['password']); ?>">
        <?php echo $fields->getField('password')->getHTML(); ?><br>

        <label>&nbsp;</label>
        <input type="submit" value="Update Customer"><br>
    </form>
    <p><a href="">Search Customers</a></p>

</main>


<style>
       #aligned .error {
              margin-left: .5em;
       }
</style>
<?php include '../view/footer.php'; ?>