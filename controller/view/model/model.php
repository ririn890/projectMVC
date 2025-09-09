<?php
class model extends Connection
{
    // protect variable untuk kebutuhan insert data
    protected $namaToko;
    protected $harga;
    protected $stock;
    protected $jeniHarga;

    protected function findAll()
    {
        $sql = "SELECT * FROM products";
        $result = $this->connect()->query($sql); // call func dari default mysql
        $product = [];

        if ($result->num_rows > 0) {
            while ($data = mysqli_fetch_assoc($result)) {
                $product[] = $data;
            }
        }

        return $product;
    }

    protected function findOne($id)
    {
        $sql = "SELECT * FROM products WHERE id = " . $id;
        $result = $this->connect()->query($sql);
        $product = [];

        if ($result->num_rows > 0) {
            while ($data = mysqli_fetch_assoc($result)) {
                $product[] = $data;
            }
        }

        return $product;
    }
}
?>