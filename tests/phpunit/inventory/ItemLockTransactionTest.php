<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|  |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author PocketMine Team
 * @link http://www.pocketmine.net/
 *
 *
 */

declare(strict_types=1);

namespace pocketmine\inventory;

use PHPUnit\Framework\TestCase;
use pocketmine\inventory\transaction\InventoryTransaction;
use pocketmine\inventory\transaction\TransactionValidationException;
use pocketmine\inventory\transaction\action\DestroyItemAction;
use pocketmine\inventory\transaction\action\DropItemAction;
use pocketmine\inventory\transaction\action\SlotChangeAction;
use pocketmine\item\Item;
use pocketmine\item\ItemLockMode;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;

class ItemLockTransactionTest extends TestCase{
	private function createPlayer(Inventory ...$permanentInventories) : Player{
		return new class($permanentInventories) extends Player{
			/** @var Inventory[] */
			private array $permanentInventories;

			/** @param Inventory[] $permanentInventories */
			public function __construct(array $permanentInventories){
				$this->permanentInventories = $permanentInventories;
			}

			public function __destruct(){}

			public function isPermanentInventory(Inventory $inventory) : bool{
				return in_array($inventory, $this->permanentInventories, true);
			}

			public function hasFiniteResources() : bool{
				return false;
			}
		};
	}

	public function testLockedInSlotCannotBeMoved() : void{
		$inventory = new SimpleInventory(1);
		$lockedItem = VanillaItems::APPLE()->setLockMode(ItemLockMode::LOCK_IN_SLOT);
		$inventory->setItem(0, $lockedItem);

		$transaction = new InventoryTransaction($this->createPlayer(), [
			new SlotChangeAction($inventory, 0, $lockedItem, VanillaItems::AIR())
		]);

		$this->expectException(TransactionValidationException::class);
		$transaction->validate();
	}

	public function testLockedInInventoryCannotCrossInventories() : void{
		$playerInventory = new SimpleInventory(1);
		$container = new SimpleInventory(1);
		$lockedItem = VanillaItems::APPLE()->setLockMode(ItemLockMode::LOCK_IN_INVENTORY);
		$playerInventory->setItem(0, $lockedItem);

		$transaction = new InventoryTransaction($this->createPlayer($playerInventory), [
			new SlotChangeAction($playerInventory, 0, $lockedItem, VanillaItems::AIR()),
			new SlotChangeAction($container, 0, VanillaItems::AIR(), $lockedItem)
		]);

		$this->expectException(TransactionValidationException::class);
		$transaction->validate();
	}

	public function testLockedInInventoryCanMoveInsidePlayerInventorySet() : void{
		$inventory = new SimpleInventory(2);
		$lockedItem = VanillaItems::APPLE()->setLockMode(ItemLockMode::LOCK_IN_INVENTORY);
		$inventory->setItem(0, $lockedItem);

		$transaction = new InventoryTransaction($this->createPlayer($inventory), [
			new SlotChangeAction($inventory, 0, $lockedItem, VanillaItems::AIR()),
			new SlotChangeAction($inventory, 1, VanillaItems::AIR(), $lockedItem)
		]);

		$transaction->validate();
		self::assertTrue(true);
	}

	public function testLockedItemsCannotBeDroppedOrDestroyed() : void{
		$player = $this->createPlayer();
		$lockedItem = VanillaItems::APPLE()->setLockMode(ItemLockMode::LOCK_IN_INVENTORY);

		foreach([new DropItemAction($lockedItem), new DestroyItemAction($lockedItem)] as $action){
			try{
				$action->validate($player);
				self::fail("Expected locked item action to be rejected");
			}catch(TransactionValidationException){
			}
		}
	}

	public function testLockModePersistsThroughNbtSerialization() : void{
		$item = VanillaItems::APPLE()->setLockMode(ItemLockMode::LOCK_IN_INVENTORY);
		$restored = Item::nbtDeserialize($item->nbtSerialize());

		self::assertSame(ItemLockMode::LOCK_IN_INVENTORY, $restored->getLockMode());
		self::assertSame(2, $restored->getNamedTag()->getByte("minecraft:item_lock"));

		$restored->setLockMode(ItemLockMode::NONE);
		self::assertNull($restored->getNamedTag()->getTag("minecraft:item_lock"));
	}
}
