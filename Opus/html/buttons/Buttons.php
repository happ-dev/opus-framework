<?php

/**
 * @Project: Opus
 * @Version: 1.0
 * @Author: Tomasz Ulazowski
 * @Date:   2026-04-01 17:14:44
 * @Last Modified by:   Tomasz Ułazowski
 * @Last Modified time: 2026-10-30 18:46:26
 **/

namespace Opus\html\buttons;

use Opus\html\form\Form;
use Opus\controller\lang\Lang;
use stdClass;

class Buttons
{
	/**
	 * Creates a configurable standard button configuration
	 *
	 * Generates an array configuration for a general-purpose button with customizable
	 * text, icon, Bootstrap variant, inline style, and disabled state.
	 * The text is resolved via Lang class. Contains a <span> placeholder for spinner integration.
	 *
	 * @param string $name Base name for the button (used in ID and name attributes)
	 * @param object|null $options Configuration object with optional properties:
	 *   - text       (string) Lang key for button label, default 'html.buttons.standard'
	 *   - icon       (string) Bootstrap icon class, default 'bi-square'
	 *   - variant    (string) Bootstrap button variant (primary|danger|dark|...), default 'primary'
	 *   - style      (string|false) Inline CSS style, default false (not added)
	 *   - disabled   (bool) Whether button is disabled, default false
	 *   - attributes (array|null) Additional HTML attributes to merge (e.g. ['data-bs-toggle' => 'modal', 'class' => 'extra-class'])
	 * @return array Button configuration array compatible with Form::addElement()
	 */
	public static function standardButton(string $name, ?object $options = new stdClass()): array
	{
		$options->text ??= 'html.buttons.standard';
		$options->icon ??= 'bi-square';
		$options->variant ??= 'primary';
		$options->style ??= false;
		$options->disabled ??= false;
		$options->attributes ??= null;

		// Create base button configuration
		$button = [
			'name' => 'standard-btn-' . $name,
			'id' => 'id_standard-btn-' . $name,
			'tag' => 'button',
			'text' => '<span></span><i class="me-1 bi '
				. $options->icon
				. '"></i><em>'
				. Lang::getInstance()->get($options->text)
				. '</em>',
			'attributes' => [
				'type' => 'button',
				'class' => 'btn btn-sm btn-' . $options->variant . ' bs-opus-black-3d'
			]
		];

		// Add attribute if specified
		if ($options->style !== false) {
			$button['attributes']['style'] = $options->style;
		}

		if ($options->disabled === true) {
			$button['attributes'][] = 'disabled';
		}

		if ($options->attributes !== null) {
			$button['attributes'] = array_merge_recursive($button['attributes'], $options->attributes);
		}

		return $button;
	}

	/**
	 * Creates a cancel button configuration
	 *
	 * This method generates an array configuration for a cancel button with:
	 * - Appropriate icon and translated text
	 * - Bootstrap styling
	 * - Optional modal dismiss functionality
	 *
	 * The returned array can be used with form rendering systems to generate
	 * HTML button elements with consistent styling and behavior.
	 *
	 * @param string $name Base name for the button (used in ID and name attributes)
	 * @param string|null $dataBsDismiss Bootstrap modal dismiss attribute value (e.g., 'modal')
	 * @return array Button configuration array
	 */
	public static function cancelButton(string $name, ?string $dataBsDismiss = null): array
	{
		// Create base button configuration
		$button = [
			'name' => 'cancel-btn-' . $name,
			'id' => 'id_cancel-btn-' . $name,
			'tag' => 'button',
			'text' => '<i class="me-1 bi bi-file-earmark-x"></i><em>' . Lang::getInstance()->get('html.buttons.cancel') . '</em>',
			'attributes' => [
				'type' => 'button',
				'class' => 'btn btn-primary btn-sm bs-opus-black-3d'
			]
		];

		// Add modal dismiss attribute if specified
		return match ($dataBsDismiss) {
			null => $button,
			default => array_merge_recursive($button, ['attributes' => ['data-bs-dismiss' => $dataBsDismiss]])
		};
	}

	/**
	 * Creates a close button configuration
	 *
	 * This method generates an array configuration for a close button with:
	 * - Appropriate icon and translated text
	 * - Bootstrap styling
	 * - Optional additional attributes
	 *
	 * The returned array can be used with form rendering systems to generate
	 * HTML button elements with consistent styling and behavior.
	 *
	 * @param string $name Base name for the button (used in ID and name attributes)
	 * @param array|null $options Optional array of additional HTML attributes to merge with button attributes
	 * @return array Button configuration array
	 */
	public static function closeButton(string $name, ?array $options = null): array
	{
		// Create base button configuration
		$button = [
			'name' => 'close-btn-' . $name,
			'id' => 'id_close-btn-' . $name,
			'tag' => 'button',
			'text' => '<i class="me-1 bi bi-file-earmark-check"></i><em>' . Lang::getInstance()->get('html.buttons.close') . '</em>',
			'attributes' => [
				'type' => 'button',
				'class' => 'btn btn-dark btn-sm bs-opus-black-3d'
			]
		];

		// Add attribute if specified
		return match ($options) {
			null => $button,
			default => array_merge_recursive($button, ['attributes' => $options])
		};
	}

	public static function closeButtonX(string $name, ?array $options = null): array
	{
		// Create base button configuration
		$button = [
			'name' => 'close-btn-' . $name,
			'id' => 'id_close-btn-' . $name,
			'tag' => 'button',
			'text' => '<i class="bi bi-x-lg"></i>',
			'attributes' => [
				'type' => 'button',
				'class' => 'btn btn-dark btn-sm bs-opus-black'
			]
		];

		// Add attribute if specified
		return match ($options) {
			null => $button,
			default => array_merge_recursive($button, ['attributes' => $options])
		};
	}

	/**
	 * Creates a submit button configuration
	 *
	 * This method generates an array configuration for a submit button with:
	 * - Appropriate icon and translated text
	 * - Bootstrap styling
	 * - Form submission functionality
	 *
	 * The returned array can be used with form rendering systems to generate
	 * HTML submit buttons with consistent styling and behavior.
	 *
	 * @param string $name Base name for the button (used in ID and name attributes)
	 * @return array Button configuration array
	 */
	public static function submitButton(string $name): array
	{
		// Create base button configuration
		return [
			'name' => 'submit-btn-' . $name,
			'id' => 'id_submit-btn-' . $name,
			'tag' => 'button',
			'text' => '<span></span><i class="me-1 bi bi-file-earmark-arrow-up"></i><em>' . Lang::getInstance()->get('html.buttons.submit') . '</em>',
			'attributes' => [
				'type' => 'submit',
				'class' => 'btn btn-danger btn-sm bs-opus-black-3d'
			]
		];
	}

	/**
	 * Creates a save button configuration
	 *
	 * This method generates an array configuration for a save button with:
	 * - Appropriate icon and translated text
	 * - Bootstrap styling
	 * - Form submission functionality
	 *
	 * The returned array can be used with form rendering systems to generate
	 * HTML save buttons with consistent styling and behavior.
	 *
	 * @param string $name Base name for the button (used in ID and name attributes)
	 * @return array Button configuration array
	 */
	public static function saveButton(string $name): array
	{
		// Create base button configuration
		return [
			'name' => 'save-btn-' . $name,
			'id' => 'id_save-btn-' . $name,
			'tag' => 'button',
			'text' => '<span></span><i class="me-1 bi bi-file-earmark-arrow-down"></i><em>' . Lang::getInstance()->get('html.buttons.save') . '</em>',
			'attributes' => [
				'type' => 'submit',
				'class' => 'btn btn-danger btn-sm bs-opus-black-3d'
			]
		];
	}

	/**
	 * Creates a login button configuration
	 *
	 * This method generates an array configuration for a login button with:
	 * - User icon and translated text based on session language
	 * - Bootstrap styling with danger color scheme
	 * - Form submission functionality
	 *
	 * The returned array can be used with form rendering systems to generate
	 * HTML login buttons with consistent styling and behavior.
	 *
	 * @param string $name Base name for the button (used in ID and name attributes)
	 * @return array Button configuration array with name, id, tag, text, and attributes
	 */
	public static function loginButton(string $name): array
	{
		// Create base button configuration
		return [
			'name' => 'login-btn-' . $name,
			'id' => 'id_login-btn-' . $name,
			'tag' => 'button',
			'text' => '<i class="me-1 bi bi-person-up"></i><em>' . Lang::getInstance()->get('html.buttons.login') . '</em>',
			'attributes' => [
				'type' => 'submit',
				'class' => 'btn btn-success btn-sm bs-opus-black-3d'
			]
		];
	}

	/**
	 * Creates a confirm toggle button (checkbox + label) HTML string
	 *
	 * Generates Bootstrap btn-check toggle with icon.
	 * Unchecked: specified icon, checked state styled via btn-outline variant.
	 * The text is resolved via Lang class.
	 *
	 * @param string $name Base name for the button (used in ID and name attributes)
	 * @param object|null $options Configuration object with optional properties:
	 *   - text       (string) Lang key for button label, default 'html.buttons.confirm'
	 *   - icon       (string) Bootstrap icon class, default 'bi-check2-circle'
	 *   - variant    (string) Bootstrap button outline variant, default 'success'
	 *   - style      (string|false) Inline CSS style on label, default false
	 *   - disabled   (bool) Whether button is disabled, default false
	 * @return string HTML string with input[checkbox] + label
	 */
	public static function confirmButton(string $name, ?object $options = new stdClass()): string
	{
		$options->text ??= 'html.buttons.confirm';
		$options->icon ??= 'bi-square';
		$options->variant ??= 'success';
		$options->style ??= false;
		$options->disabled ??= false;

		$id = 'id_confirm-btn-' . $name;
		$disabled = $options->disabled ? ' disabled' : '';
		$style = $options->style !== false ? ' style="' . $options->style . '"' : '';

		return '<input type="checkbox" class="btn-check" name="confirm-btn-' . $name
			. '" id="' . $id . '" autocomplete="off"' . $disabled . '>'
			. '<label class="btn btn-sm btn-outline-' . $options->variant . ' bs-opus-black-3d"'
			. $style . ' for="' . $id . '">'
			. '<i class="me-1 bi ' . $options->icon . '"></i><em>' . Lang::getInstance()->get($options->text) . '</em></label>';
	}

	/**
	 * Creates a form with a standard set of modal dialog buttons
	 *
	 * This method generates a Form object containing three standard buttons:
	 * - Cancel button (with modal dismiss attribute)
	 * - Submit button
	 * - Close button (with modal dismiss attribute)
	 *
	 * @param string $name Base name for all buttons (used in ID and name attributes)
	 * @param array|null $options Optional array of additional configuration options
	 * @return Form Form object containing the three standard modal buttons
	 * 	- id_cancel-btn-{$name}
	 *  - id_submit-btn-{$name}
	 *  - id_close-btn-{$name}
	 */
	public static function modalButtons(string $name, ?array $options = null): Form
	{
		$form = new Form();

		// id_cancel-btn-{$name}
		$form->addElement(self::cancelButton($name, 'modal'));

		// id_submit-btn-{$name}
		$form->addElement(self::submitButton($name));

		// id_close-btn-{$name}
		$form->addElement(self::closeButton(
			$name,
			match ($options) {
				null => ['data-bs-dismiss' => 'modal'],
				default => array_merge_recursive(['data-bs-dismiss' => 'modal'], $options)
			}
		));

		return $form;
	}

	/**
	 * Creates a form with a standard set of offcanvas dialog buttons
	 *
	 * This method generates a Form object containing three standard buttons for offcanvas components:
	 * - Cancel button (with offcanvas dismiss attribute)
	 * - Submit button
	 * - Close button (with offcanvas dismiss attribute and optional additional attributes)
	 *
	 * @param string $name Base name for all buttons (used in ID and name attributes)
	 * @param array|null $options Optional array of additional HTML attributes to merge with close button
	 * @return Form Form object containing the three standard offcanvas buttons
	 * 	- id_cancel-btn-{$name}
	 *  - id_submit-btn-{$name}
	 *  - id_close-btn-{$name}
	 */
	public static function offcanvasButtons(string $name, ?array $options = null): Form
	{
		$form = new Form();

		// id_cancel-btn-{$name}
		$form->addElement(self::cancelButton($name, 'offcanvas'));

		// id_submit-btn-{$name}
		$form->addElement(self::submitButton($name));

		// id_close-btn-{$name}
		$form->addElement(self::closeButton(
			$name,
			match ($options) {
				null => ['data-bs-dismiss' => 'offcanvas'],
				default => array_merge_recursive(['data-bs-dismiss' => 'offcanvas'], $options)
			}
		));

		return $form;
	}
}
