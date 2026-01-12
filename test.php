<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Test Pusher Notification</title>

   <style>
      body {
         font-family: Arial;
         background: #f5f7fb;
         padding: 40px;
      }

      .card {
         width: 350px;
         background: #fff;
         padding: 20px;
         border-radius: 12px;
         box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      }

      input {
         width: 100%;
         padding: 10px;
         margin-bottom: 15px;
         border-radius: 6px;
         border: 1px solid #ccc;
      }

      button {
         width: 100%;
         padding: 12px;
         background: #007bff;
         color: #fff;
         border: none;
         border-radius: 6px;
         cursor: pointer;
      }

      button:hover {
         background: #0056b3;
      }
   </style>

</head>

<body>

   <h2>Form Kirim Notifikasi Realtime</h2>

   <div class="card">
      <label>Nama Customer</label>
      <input type="text" id="customerName" placeholder="Masukkan nama customer">

      <label>Total Bayar</label>
      <input type="number" id="totalBayar" placeholder="Masukkan total bayar">

      <button id="sendBtn">🔥 Kirim Notifikasi</button>
   </div>

   <script>
      // Saat tombol klik → kirim AJAX ke trigger.php
      document.getElementById("sendBtn").addEventListener("click", () => {

         const name = document.getElementById("customerName").value;
         const total = document.getElementById("totalBayar").value;

         if (name.trim() === "" || total.trim() === "") {
            alert("Semua field wajib diisi!");
            return;
         }

         fetch("trigger.php?customer=" + encodeURIComponent(name) + "&total=" + encodeURIComponent(total))
            .then(res => res.json())
            .then(res => {
               console.log("RESULT:", res);
               alert("Notifikasi berhasil dikirim!");
            });
      });
   </script>

</body>

</html>