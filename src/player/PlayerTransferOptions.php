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

namespace pocketmine\player;

use pocketmine\lang\KnownTranslationFactory;
use pocketmine\lang\Translatable;

final class PlayerTransferOptions{

	private string $address;
	private int $port;

	private Translatable|string $disconnectMessage;

	private ?string $titleText = null;
	private ?bool $titleVisible = null;

	private ?string $bodyText = null;
	private ?bool $bodyVisible = null;

	private ?string $cancelButtonText = null;
	private ?bool $cancelButtonVisible = null;
	private ?float $cancelButtonDelaySeconds = null;

	public function __construct(string $address, int $port = 19132, Translatable|string|null $disconnectMessage = null){
		$this->address = $address;
		$this->port = $port;
		$this->disconnectMessage = $disconnectMessage ?? KnownTranslationFactory::pocketmine_disconnect_transfer();
	}

	/**
	 * Creates a new PlayerTransferOptions instance with the given address and port.
	 */
	public static function create(string $address, int $port = 19132) : self{
		return new self($address, $port);
	}

	/**
	 * Sets the destination server address. This could be an IP or a domain name.
	 */
	public function setAddress(string $address) : self{
		$this->address = $address;
		return $this;
	}

	/**
	 * Returns the destination server address. This could be an IP or a domain name.
	 */
	public function getAddress() : string{
		return $this->address;
	}

	/**
	 * Sets the destination server port.
	 */
	public function setPort(int $port) : self{
		$this->port = $port;
		return $this;
	}

	/**
	 * Returns the destination server port.
	 */
	public function getPort() : int{
		return $this->port;
	}

	/**
	 * Sets the disconnect reason shown in the server log and on the console.
	 */
	public function setDisconnectMessage(Translatable|string $disconnectMessage) : self{
		$this->disconnectMessage = $disconnectMessage;
		return $this;
	}

	/**
	 * Returns the disconnect reason shown in the server log and on the console.
	 */
	public function getDisconnectMessage() : Translatable|string{
		return $this->disconnectMessage;
	}

	/**
	 * Sets the title text shown in the transfer screen.
	 */
	public function setTitleText(string $titleText) : self{
		$this->titleText = $titleText;
		return $this;
	}

	/**
	 * Returns the title text shown in the transfer screen.
	 */
	public function getTitleText() : ?string{
		return $this->titleText;
	}

	/**
	 * Sets whether the title text is visible in the transfer screen.
	 */
	public function setTitleVisible(bool $titleVisible) : self{
		$this->titleVisible = $titleVisible;
		return $this;
	}

	/**
	 * Returns whether the title text is visible in the transfer screen.
	 */
	public function getTitleVisible() : ?bool{
		return $this->titleVisible;
	}

	/**
	 * Sets the body text shown in the transfer screen.
	 */
	public function setBodyText(string $bodyText) : self{
		$this->bodyText = $bodyText;
		return $this;
	}

	/**
	 * Returns the body text shown in the transfer screen.
	 */
	public function getBodyText() : ?string{
		return $this->bodyText;
	}

	/**
	 * Sets whether the body text is visible in the transfer screen.
	 */
	public function setBodyVisible(bool $bodyVisible) : self{
		$this->bodyVisible = $bodyVisible;
		return $this;
	}

	/**
	 * Returns whether the body text is visible in the transfer screen.
	 */
	public function getBodyVisible() : ?bool{
		return $this->bodyVisible;
	}

	/**
	 * Sets the cancel button text shown in the transfer screen.
	 */
	public function setCancelButtonText(string $cancelButtonText) : self{
		$this->cancelButtonText = $cancelButtonText;
		return $this;
	}

	/**
	 * Returns the cancel button text shown in the transfer screen.
	 */
	public function getCancelButtonText() : ?string{
		return $this->cancelButtonText;
	}

	/**
	 * Sets whether the cancel button is visible in the transfer screen.
	 */
	public function setCancelButtonVisible(bool $cancelButtonVisible) : self{
		$this->cancelButtonVisible = $cancelButtonVisible;
		return $this;
	}

	/**
	 * Returns whether the cancel button is visible in the transfer screen.
	 */
	public function getCancelButtonVisible() : ?bool{
		return $this->cancelButtonVisible;
	}

	/**
	 * Sets the delay in seconds before the cancel button is enabled in the transfer screen.
	 */
	public function setCancelButtonDelaySeconds(float $cancelButtonDelaySeconds) : self{
		$this->cancelButtonDelaySeconds = $cancelButtonDelaySeconds;
		return $this;
	}

	/**
	 * Returns the delay in seconds before the cancel button is enabled in the transfer screen.
	 */
	public function getCancelButtonDelaySeconds() : ?float{
		return $this->cancelButtonDelaySeconds;
	}
}
