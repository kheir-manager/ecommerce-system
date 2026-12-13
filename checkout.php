<?php
require_once 'config/database.php';require_once 'includes/functions.php';require_login();$uid=current_user()['id'];
$st=$pdo->prepare("SELECT ci.*,p.name,p.stock,p.store_id,p.wholesale_price,p.min_wholesale_qty FROM carts c JOIN cart_items ci ON ci.cart_id=c.id JOIN products p ON p.id=ci.product_id WHERE c.user_id=?");$st->execute([$uid]);$items=$st->fetchAll();if(!$items)redirect('cart.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check();
 $address=trim($_POST['address']??'');
 $method=$_POST['payment_method']??'cash_on_delivery';
 $paymentDetails=[];
 $errors=[];
 if(!$address) $errors[]='Delivery address is required.';
 if(!in_array($method,['cash_on_delivery','mobile_money','bank_transfer'],true)) $errors[]='Please select a valid payment method.';
 if($method==='mobile_money'){
   $provider=$_POST['mobile_provider']??'';
   $phone=trim($_POST['mobile_phone']??'');
   if(!in_array($provider,['M-Pesa','Tigo Pesa','Airtel Money','HaloPesa'],true)) $errors[]='Choose your mobile money network.';
   if(!preg_match('/^0[0-9]{9}$/',$phone)) $errors[]='Enter a valid 10-digit mobile money number starting with 0.';
   $paymentDetails=['provider'=>$provider,'phone'=>$phone];
 }
 if($method==='bank_transfer'){
   $bank=trim($_POST['bank_name']??'');
   $holder=trim($_POST['account_holder']??'');
   $reference=trim($_POST['transfer_reference']??'');
   if($bank==='') $errors[]='Enter the bank name.';
   if($holder==='') $errors[]='Enter the account holder name.';
   if($reference==='') $errors[]='Enter the transfer reference/transaction number.';
   $paymentDetails=['bank_name'=>$bank,'account_holder'=>$holder,'transfer_reference'=>$reference];
 }
 if($errors){flash(implode(' ',$errors),'error');}
 else{
 try{
  $pdo->beginTransaction();$groups=[];
  foreach($items as $it){if($it['quantity']>$it['stock'])throw new Exception('Insufficient stock for '.$it['name']);$price=$it['unit_price'];if($it['wholesale_price']&&$it['quantity']>=$it['min_wholesale_qty'])$price=$it['wholesale_price'];$groups[$it['store_id']][]=['item'=>$it,'price'=>$price];}
  $paymentStatus=$method==='cash_on_delivery'?'unpaid':'pending';
  $detailsJson=$paymentDetails?json_encode($paymentDetails,JSON_UNESCAPED_UNICODE):null;
  foreach($groups as $store=>$rows){$sum=0;foreach($rows as $r)$sum+=$r['price']*$r['item']['quantity'];
   $pdo->prepare("INSERT INTO orders(user_id,store_id,total_amount,delivery_address,payment_method,payment_details,payment_status,status) VALUES(?,?,?,?,?,?,?,'pending')")->execute([$uid,$store,$sum,$address,$method,$detailsJson,$paymentStatus]);
   $oid=(int)$pdo->lastInsertId();foreach($rows as $r){$it=$r['item'];$pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)")->execute([$oid,$it['product_id'],$it['quantity'],$r['price']]);$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=?")->execute([$it['quantity'],$it['product_id']]);$commission=(float)$pdo->query("SELECT commission_rate FROM settings WHERE id=1")->fetchColumn();$pdo->prepare("INSERT INTO commissions(order_id,store_id,amount,rate) VALUES(?,?,?,?)")->execute([$oid,$store,round($r['price']*$it['quantity']*$commission/100,2),$commission]);}
  }
  $pdo->prepare("DELETE ci FROM cart_items ci JOIN carts c ON c.id=ci.cart_id WHERE c.user_id=?")->execute([$uid]);$pdo->commit();
  flash($method==='cash_on_delivery'?'Order submitted successfully. Pay when your order is delivered.':'Order submitted. Your payment information has been saved for manual/demo verification. No real payment was charged.');redirect('customer/orders.php');
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash($e->getMessage(),'error');}
 }
}
$page_title='Checkout';require 'includes/header.php';$total=0;foreach($items as $i)$total+=$i['unit_price']*$i['quantity']; ?>
<div class="form-card"><h1>Checkout</h1><p>Orders containing products from different vendors are automatically split by store.</p><?php show_flash(); ?><p class="price">Estimated total: <?= money($total) ?></p><form method="post" id="checkoutForm"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Delivery address</label><textarea name="address" required placeholder="Street, area, district, region"></textarea><label>Payment method</label><select name="payment_method" id="paymentMethod" required><option value="cash_on_delivery">Cash on delivery</option><option value="mobile_money">Mobile money</option><option value="bank_transfer">Bank transfer</option></select>
<div class="panel" id="mobileFields" hidden><h3>Mobile Money Details</h3><label>Mobile money network</label><select name="mobile_provider" id="mobileProvider"><option value="">Choose network</option><option>M-Pesa</option><option>Tigo Pesa</option><option>Airtel Money</option><option>HaloPesa</option></select><label>Mobile money phone number</label><input type="tel" name="mobile_phone" id="mobilePhone" inputmode="numeric" maxlength="10" pattern="0[0-9]{9}" placeholder="07XXXXXXXX"><small class="muted">Enter 10 digits, starting with 0.</small></div>
<div class="panel" id="bankFields" hidden><h3>Bank Transfer Details</h3><label>Bank name</label><input type="text" name="bank_name" id="bankName" placeholder="e.g. CRDB, NMB, NBC"><label>Account holder name</label><input type="text" name="account_holder" id="accountHolder" placeholder="Name used for the transfer"><label>Transfer reference / transaction number</label><input type="text" name="transfer_reference" id="transferReference" placeholder="Enter reference number"></div>
<div class="panel"><b>Payment simulation</b><p class="muted">For Mobile Money and Bank Transfer, complete the relevant details above and continue to place your order. This coursework simulation records the information for manual verification; it does not debit your account or make a real payment. Cash on Delivery is paid upon delivery.</p></div><button class="btn">Continue &amp; Place Order</button></form>
<script>
(function(){const method=document.getElementById('paymentMethod'),mobile=document.getElementById('mobileFields'),bank=document.getElementById('bankFields');const mobileProvider=document.getElementById('mobileProvider'),mobilePhone=document.getElementById('mobilePhone'),bankName=document.getElementById('bankName'),holder=document.getElementById('accountHolder'),reference=document.getElementById('transferReference');function update(){const m=method.value==='mobile_money',b=method.value==='bank_transfer';mobile.hidden=!m;bank.hidden=!b;mobileProvider.required=m;mobilePhone.required=m;bankName.required=b;holder.required=b;reference.required=b;}method.addEventListener('change',update);update();})();
</script></div>
<?php require 'includes/footer.php'; ?>
