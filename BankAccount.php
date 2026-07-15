<?php
class BankAccount {
    // (Encapsulation)
    private $balance = 0;

    // إيداع مبلغ
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            echo " تم إيداع $amount بنجاح.<br>";
        } else {
            echo " المبلغ المودع يجب أن يكون أكبر من صفر.<br>";
        }
    }

    // سحب مبلغ
    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            echo " تم سحب $amount بنجاح.<br>";
        } else {
            echo " عملية السحب غير مسموحة: المبلغ أكبر من الرصيد أو غير صالح.<br>";
        }
    }

    // عرض الرصيد الحالي
    public function getBalance() {
        return $this->balance;
    }
}

$account = new BankAccount();
$account->deposit(500);          // إيداع 500
$account->withdraw(200);