<?php
class ProductView extends ProductController
{
    public function show()
    {
        $products = $this->getProducts(); // call func controller product
        foreach ($products as $product) { ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo $product['nama toko']; ?></td>
                <td><?php echo $product['harga']; ?></td>
                <td><?php echo $product['stock']; ?></td>
                <td><?php echo $product['jenis roti']; ?></td>
            </tr>
        <?php }
    }

    public function find()
    {
        $detailProduct = $this->getProductBy(); // call func controller product
        if (empty($detailProduct)) {
            return;
        }

        foreach ($detailProduct as $detail) { ?>
            <div>
                <h3><?php echo $detail['nama toko']; ?></h3>
                <p>Harga: Rp. <?php echo $detail['harga']; ?></p>
                <p>Stock: <?php echo $detail['stock']; ?></p>
                <h3><?php echo $detail['jenis roti']; ?></h3>
            </div>
        <?php }
    }
}
?>
