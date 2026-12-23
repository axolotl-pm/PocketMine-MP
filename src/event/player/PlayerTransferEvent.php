<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|_|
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

namespace pocketmine\event\player;

use pocketmine\event\Cancellable;
use pocketmine\event\CancellableTrait;
use pocketmine\lang\Translatable;
use pocketmine\player\Player;
use pocketmine\player\PlayerTransferOptions;

/**
 * Called when a player attempts to be transferred to another server, e.g. by using /transferserver.
 */
class PlayerTransferEvent extends PlayerEvent implements Cancellable{
	use CancellableTrait;

	public function __construct(
		Player $player,
		protected PlayerTransferOptions $options
	){
		$this->player = $player;
	}

	/**
	 * Returns the transfer options for this event.
	 *
	 * Options contain destination server address, port and other information that will be sent to the player when transferring.
	 *
	 * @return PlayerTransferOptions
	 */
	public function getOptions() : PlayerTransferOptions{
		return $this->options;
	}

	/**
	 * Returns the destination server address. This could be an IP or a domain name.
	 *
	 * @deprecated Use {@link PlayerTransferOptions::getAddress()} instead.
	 */
	public function getAddress() : string{
		return $this->options->getAddress();
	}

	/**
	 * Sets the destination server address.
	 *
	 * @deprecated Use {@link PlayerTransferOptions::setAddress()} instead.
	 */
	public function setAddress(string $address) : void{
		$this->options->setAddress($address);
	}

	/**
	 * Returns the destination server port.
	 *
	 * @deprecated Use {@link PlayerTransferOptions::getPort()} instead.
	 */
	public function getPort() : int{
		return $this->options->getPort();
	}

	/**
	 * Sets the destination server port.
	 *
	 * @deprecated Use {@link PlayerTransferOptions::setPort()} instead.
	 */
	public function setPort(int $port) : void{
		$this->options->setPort($port);
	}

	/**
	 * Returns the disconnect reason shown in the server log and on the console.
	 *
	 * @deprecated Use {@link PlayerTransferOptions::getDisconnectMessage()} instead.
	 */
	public function getMessage() : Translatable|string{
		return $this->options->getDisconnectMessage();
	}

	/**
	 * Sets the disconnect reason shown in the server log and on the console.
	 *
	 * @deprecated Use {@link PlayerTransferOptions::setDisconnectMessage()} instead.
	 */
	public function setMessage(Translatable|string $message) : void{
		$this->options->setDisconnectMessage($message);
	}
}
