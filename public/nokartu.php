<?php
include "config.php";
$rfid = mysqli_query($conn, "SELECT * FROM tmprfid");
$data = mysqli_fetch_array($rfid);

if ($data) {
    echo '<input type="text" name="nokartu" value="'.$data['nokartu'].'" readonly
    class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 text-gray-700 focus:ring-2 focus:ring-[#59E1D2] focus:outline-none">';
} else {
    echo '<input type="text" name="nokartu" placeholder="Tempelkan kartu RFID..."
    readonly class="w-full bg-[#DDF9F9] rounded-md px-4 py-3 text-gray-500 focus:ring-2 focus:ring-[#59E1D2] focus:outline-none">';
}
?>
