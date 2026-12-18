<?php

namespace Tests\Unit;

class UpdateTest extends \PHPUnit\Framework\TestCase
	{
	public function testBlankDateNullOnUpdate() : void
		{
		$transaction = new \PHPFUI\ORM\Transaction();
		$test = new \Tests\App\Record\DateRecord();
		$test->dateDefaultNull = '';
		$id = $test->insert();
		$this->assertNull($test->dateDefaultNull, 'dateDefaultNull is not null after insert');
		$this->assertEquals(0, $id, '$id is not zero');
		$insertedTest = new \Tests\App\Record\DateRecord($id);
		$this->assertNull($insertedTest->dateDefaultNull, 'dateDefaultNull is not null after read');
		$insertedTest->dateDefaultNull = '';
		$insertedTest->update();
		$this->assertNull($insertedTest->dateDefaultNull, 'dateDefaultNull is not null after update');
		$insertedTest2 = new \Tests\App\Record\DateRecord($id);
		$this->assertNull($insertedTest2->dateDefaultNull, 'dateDefaultNull is not null after read 2');

		$this->assertTrue($transaction->rollBack());
		}

	public function testRecordUpdate() : void
		{
		$transaction = new \PHPFUI\ORM\Transaction();
		$customerTable = new \Tests\App\Table\Customer();
		$this->assertEquals(29, $customerTable->count());
		$condition = new \PHPFUI\ORM\Condition('last_name', 'Wells');
		$condition->or(new \PHPFUI\ORM\Condition('first_name', 'Bruce'));
		$customerTable->setWhere($condition);
		$this->assertEquals(0, $customerTable->count());

		$customerTable2 = new \Tests\App\Table\Customer();
		$condition2 = new \PHPFUI\ORM\Condition('last_name', 'Kupkova');
		$condition2->and(new \PHPFUI\ORM\Condition('first_name', 'Helena'));
		$customerTable2->setWhere($condition2);
		$this->assertEquals(1, $customerTable2->count());

		$customer = new \Tests\App\Record\Customer(15);
		$this->assertEquals('Helena', $customer->first_name);
		$this->assertEquals('Kupkova', $customer->last_name);
		$customer->first_name = 'Bruce';
		$customer->last_name = 'Wells';
		$customer->update();
		$this->assertEquals(1, $customerTable->count());
		$this->assertEquals(0, $customerTable2->count());

		$this->assertTrue($transaction->rollBack());
		$this->assertEquals(0, $customerTable->count());
		$this->assertEquals(1, $customerTable2->count());
		$customerTable->setWhere();
		$this->assertEquals(29, $customerTable->count());
		}

	public function testTableUpdate() : void
		{
		$transaction = new \PHPFUI\ORM\Transaction();
		$customerTable = new \Tests\App\Table\Customer();
		$this->assertEquals(29, $customerTable->count());
		$condition = new \PHPFUI\ORM\Condition('last_name', 'Wells');
		$condition->or(new \PHPFUI\ORM\Condition('first_name', 'Bruce'));
		$customerTable->setWhere($condition);
		$this->assertEquals(0, $customerTable->count());

		$customerTable2 = new \Tests\App\Table\Customer();
		$condition2 = new \PHPFUI\ORM\Condition('last_name', 'Kupkova');
		$condition2->and(new \PHPFUI\ORM\Condition('first_name', 'Helena'));
		$customerTable2->setWhere($condition2);
		$this->assertEquals(1, $customerTable2->count());
		$customerFound = $customerTable2->getRecordCursor()->current();
		$this->assertEquals('Helena', $customerFound->first_name);
		$this->assertEquals('Kupkova', $customerFound->last_name);

		$customerTable2->update(['last_name' => 'Wells', 'first_name' => 'Bruce']);
		$customer = new \Tests\App\Record\Customer($customerFound->customer_id);
		$this->assertEquals('Bruce', $customer->first_name);
		$this->assertEquals('Wells', $customer->last_name);
		$this->assertEquals(1, $customerTable->count());
		$this->assertEquals(0, $customerTable2->count());

		$this->assertTrue($transaction->rollBack());
		$this->assertEquals(0, $customerTable->count());
		$this->assertEquals(1, $customerTable2->count());
		$customerTable->setWhere();
		$this->assertEquals(29, $customerTable->count());
		}
	}
