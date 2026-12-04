<?php
/**
 * BuddyPress Xprofile Custom Field Types
 *
 * @package    BuddyPress Xprofile Custom Field Types
 * @copyright  Copyright (c) 2018, Brajesh Singh
 * @license    https://www.gnu.org/licenses/gpl.html GNU Public License
 * @author     Brajesh Singh
 * @since      1.0.0
 */

use BPXProfileCFTR\Contracts\Field_Type_Multi_Valued;
use BPXProfileCFTR\Contracts\Field_Type_Selectable;

// Do not allow direct access over web.
defined( 'ABSPATH' ) || exit;

/**
 * Returns a mapping of field types to their implementation class.
 *
 * @return array Key/value pairs (field type => class name).
 */
function bpxcftr_get_field_types() {
	$fields = array(
		// I haven't changed the field type name to make it drop-in replacement for BuddyPress Xprofile Custom Fields Type plugin.
		'birthdate'                    => 'BPXProfileCFTR\Field_Types\Field_Type_Birthdate',
		'email'                        => 'BPXProfileCFTR\Field_Types\Field_Type_Email',
		'web'                          => 'BPXProfileCFTR\Field_Types\Field_Type_Web',
		'datepicker'                   => 'BPXProfileCFTR\Field_Types\Field_Type_Datepicker',
		'select_custom_post_type'      => 'BPXProfileCFTR\Field_Types\Field_Type_Select_Post_Type',
		'country'                      => 'BPXProfileCFTR\Field_Types\Field_Type_Country',
		'multiselect_custom_post_type' => 'BPXProfileCFTR\Field_Types\Field_Type_Multi_Select_Post_Type',
		'select_custom_taxonomy'       => 'BPXProfileCFTR\Field_Types\Field_Type_Select_Taxonomy',
		'multiselect_custom_taxonomy'  => 'BPXProfileCFTR\Field_Types\Field_Type_Multi_Select_Taxonomy',
		'checkbox_acceptance'          => 'BPXProfileCFTR\Field_Types\Field_Type_Checkbox_Acceptance',
		'image'                        => 'BPXProfileCFTR\Field_Types\Field_Type_Image',
		'file'                         => 'BPXProfileCFTR\Field_Types\Field_Type_File',
		'color'                        => 'BPXProfileCFTR\Field_Types\Field_Type_Color',
		'decimal_number'               => 'BPXProfileCFTR\Field_Types\Field_Type_Decimal_Number',
		'number_minmax'                => 'BPXProfileCFTR\Field_Types\Field_Type_Number_Min_Max',
		'slider'                       => 'BPXProfileCFTR\Field_Types\Field_Type_Slider',
		'fromto'                       => 'BPXProfileCFTR\Field_Types\Field_Type_From_To',
		'oembed'                       => 'BPXProfileCFTR\Field_Types\Field_Type_Oembed',
		'token'                        => 'BPXProfileCFTR\Field_Types\Field_Type_Token',
		'tags'                         => 'BPXProfileCFTR\Field_Types\Field_Type_Tags',
	);

	return $fields;
}

/**
 * Returns field types which support the select2 js.
 *
 * @return array
 */
function bpxcftr_get_selectable_field_types() {
	$types = array(
		'selectbox',
		'multiselectbox',
		'select_custom_post_type',
		'multiselect_custom_post_type',
		'select_custom_taxonomy',
		'multiselect_custom_taxonomy',
		'tags',
	);

	return apply_filters( 'bpxcftr_selectable_types', $types );
}
/**
 * Returns an array of allowed file extensions.
 *
 * @param string $type possible values 'image', 'file'.
 *
 * @return array
 */
function bpxcftr_get_allowed_file_extensions( $type ) {

	$extensions = array(
		'file'  => array(
			'doc',
			'docx',
			'pdf',
		),
		'image' => array(
			'jpg',
			'jpeg',
			'gif',
			'png',
		),
	);

	$extensions = apply_filters( 'bpxcftr_allowed_extensions', $extensions );

	return isset( $extensions[ $type ] ) ? $extensions[ $type ] : array();
}

/**
 * Returns maximum allowed file size.
 *
 * @param string $type field type.
 *
 * @return int|mixed
 */
function bpxcftr_get_allowed_file_size( $type ) {

	$sizes = array(
		'file'  => 8,
		'image' => 8,
	);

	$sizes = apply_filters( 'bpxcftr_allowed_sizes', $sizes );
	return isset( $sizes[ $type ] ) ? $sizes[ $type ] : 0;
}

/**
 * Is field type selectable?
 *
 * Used for deciding when to apply select2
 *
 * @param BP_XProfile_Field $field field object.
 *
 * @return bool
 */
function bpxcftr_is_selectable_field( $field ) {
	$selectable_types = bpxcftr_get_selectable_field_types();
	return in_array( $field->type, $selectable_types ) || $field->type_obj instanceof Field_Type_Selectable ;
}

/**
 * Is field type multi valued?
 *
 * Used for deciding when to apply select2
 *
 * @param BP_XProfile_Field $field field object.
 *
 * @return bool
 */
function bpxcftr_is_multi_valued_field( $field ) {
	$selectable_types = apply_filters( 'bpxcftr_multi_valued_types', array( 'multiselectbox', 'tags' ) );

	return in_array( $field->type, $selectable_types, true ) || $field->type_obj instanceof Field_Type_Multi_Valued;
}

/**
 * It is a workaround to get the field at the time is_valid() is called on field types.
 * BuddyPress does not pass the id at the moment.
 *
 * @return BP_XProfile_Field|null
 */
function bpxcftr_get_current_field() {
	return bp_xprofile_cftr()->data->current_field;
}

/**
 * Saves the current field value.
 *
 * @param BP_XProfile_Field|null $field field object or null.
 */
function bpxcftr_set_current_field( $field ) {
	bp_xprofile_cftr()->data->current_field = $field;
}

/**
 * Safely unserializes data.
 *
 * @param mixed $data Data to be unserialized.
 *
 * @return mixed
 */
function bpxcftr_safe_unserialize( $data ) {
	if ( is_serialized( $data ) ) {
		// Don't attempt to unserialize data that wasn't serialized going in.
		return @unserialize( trim( $data ), array(
			'allowed_classes' => false,
		) );
	}

	return $data;
}