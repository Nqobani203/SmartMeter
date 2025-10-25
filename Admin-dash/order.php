<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Smart Meter</title>
<style>
body {
  font-family: sans-serif;
  margin: 0;
  background-image: url(images/metermind2.jpg);
  background-size: cover;
  background-position: center;
  height: 100vh;
  place-items: center;
}
.container {
  background-color: rgba(255, 255, 255, 0.8);
  padding: 30px;
  border-radius: 10px;
  margin: auto;
  width: 50%;
  text-align: center;
}
.title {
  font-size: 2em;
  margin-bottom: 20px;
}
.input-field {
  margin-bottom: 15px;
}
.input-field input {
  padding: 10px;
  width: 100%;
  border: 1px solid #ccc;
  border-radius: 5px;
}
.textarea {
  width: 100%;
  height: 100px;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
}
.button {
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
</style>
</head>
<body>
<div class="container">
  <h1 class="title">ORDER SMART METER</h1>
  <form action="order.inc.php" method="POST">
    <div class="input-field">
      <input type="text" name="name" placeholder="Your Name">
    </div>
    <div class="input-field">
      <input type="email" name="email" placeholder="Your Email">
    </div>
    <div class="input-field">
      <input type="text" name="mobile" placeholder="Your Mobile">
    </div>
    <div class="input-field">
      <input type="text" name="address" placeholder="Your Address">
    </div>
    <div class="input-field">
      <textarea name="message" rows="5" cols="50" placeholder="Your Message"></textarea>
    </div>
    <button type="submit" name="submit" class="button">ORDER</button>
  </form>
</div>
</body>
</html>
