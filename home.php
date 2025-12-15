<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
   /* Style dasar select */
    select {
        width: 220px;              
        padding: 8px 12px;         
        font-size: 16px;           
        border: 1px solid #ccc;   
        border-radius: 5px;        
        background-color: #fff;   
        color: #333;              
        appearance: none;          
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;           
        transition: all 0.3s ease; 
    }
    label{
        font-size: 24px;
    }
   /* Style dasar tombol */
    button {
        padding: 10px 20px;         
        font-size: 16px;            
        font-weight: bold;            
        color: #fff;                 
        background-color: #007BFF;   
        border: none;                 
        border-radius: 5px;           
        cursor: pointer;              
        transition: all 0.3s ease;    
    }
    nav {
        background-color: #030303ff;
        color: #fff;
        padding: 15px 20px;
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.2);

    }
    form {
    width: 40%;
    margin: 50px auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background-color: #f9f9f9;
    }

</style>
<body>
    <nav> OPERSI BANGUN DATAR</nav>
    <br>
    <form action="hasil_bangun.php">
    <label for="">PILIH OPERASI</label>
    <select name="bangun_datar" id="bangun_datar" required>
        <option value="">-- Pilih Opersi --</option>
        <option value="Segitiga">Segitiga</option>
        <option value="Persegi">Persegi</option>
        <option value="Lingkaran">Lingkaran</option>
        <option value="Persegi Panjang">Persegi Panjang</option>
        <option value="Jajar Genjang">Jajar genjang</option>           
    </select>
    <button type="Submit">Submit</button>
    </form>
</body>
</html>