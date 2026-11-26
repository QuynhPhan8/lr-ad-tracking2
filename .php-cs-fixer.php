<?php

return (new PhpCsFixer\Config())
    ->setRules(array(
        '@PSR12' => true,
        /*---------- Array ---------- */
        'array_syntax' => array('syntax' => 'short'),
        'no_multiline_whitespace_around_double_arrow' => true,
        'no_trailing_comma_in_singleline' => true,
        'no_whitespace_before_comma_in_array' => true,
        'normalize_index_brace' => true,
        'trim_array_spaces' => true,
        'whitespace_after_comma_in_array' => ['ensure_single_space' => true],

        /*---------- attributes ---------- */
        'ordered_attributes' => ['sort_algorithm' => 'alpha'],

        /*---------- basic ---------- */
        'braces_position' => [
            'allow_single_line_anonymous_functions' => true,
            'allow_single_line_empty_anonymous_classes' => true,
            'anonymous_classes_opening_brace' => 'same_line',
            'anonymous_functions_opening_brace' => 'same_line',
            'classes_opening_brace' => 'next_line_unless_newline_at_signature_end',
            'control_structures_opening_brace' => 'same_line',
            'functions_opening_brace' => 'next_line_unless_newline_at_signature_end',
        ],
        'no_multiple_statements_per_line' => true,
        'no_trailing_comma_in_singleline' => [ 'elements' => ['arguments', 'array_destructuring', 'array', 'group_import']],
        'single_line_empty_body' => true,

        /*---------- Cast Notation ---------- */
        'cast_spaces' => ['space' => 'single'],

        /*---------- Class ---------- */
        'class_attributes_separation' => [ 'elements' => ['const' => 'one', 'method' => 'one', 'property' => 'one', 'trait_import' => 'none', 'case' => 'none']],
        'class_definition' => [
            'single_line' => true,
            'single_item_single_line' => true,
            'multi_line_extends_each_single_line' => true,
            'space_before_parenthesis' => true,
            'inline_constructor_arguments' => true,
        ],
        'no_blank_lines_after_class_opening' => true,
        'no_null_property_initialization' => true,
        'single_class_element_per_statement' =>  [ 'elements' =>  ['const', 'property']],
        'visibility_required' =>  [ 'elements' =>  ['property', 'method', 'const']],

        /*---------- Comment ---------- */
        'no_empty_comment' => true,
        'no_trailing_whitespace_in_comment' => true,
        'single_line_comment_spacing' => true,
        'single_line_comment_style' => ['comment_types' => ['hash']],

        /*---------- Control Structure ---------- */
        'control_structure_continuation_position' => ['position' => 'same_line'],
        'elseif' => true,
        'include' => true,
        'no_break_comment' => ['comment_text' => 'no break'],
        'no_useless_else' => true,
        'simplified_if_return' => true,
        'switch_case_semicolon_to_colon' => true,
        'trailing_comma_in_multiline' => [ 'elements' =>  ['arrays']],

        /*---------- Function ---------- */
        'function_declaration' => [
            'closure_fn_spacing' => 'one',
            'closure_function_spacing' => 'one',
            'trailing_comma_single_line' => false,
        ],
        'type_declaration_spaces' => [ 'elements' =>  ['function', 'property']],
        'lambda_not_used_import' => true,
        'method_argument_space' => [
            'keep_multiple_spaces_after_comma' => false,
            'on_multiline' => 'ensure_fully_multiline',
            'attribute_placement' => 'same_line',
        ],
        'no_spaces_after_function_name' => true,
        'return_type_declaration' => ['space_before' => 'none'],

        /*---------- Import ---------- */
        'no_unused_imports' => true,

        /*---------- Language Construct ---------- */
        'combine_consecutive_issets' => true,
        'combine_consecutive_unsets' => true,
        'single_space_around_construct' => true,

        /*---------- Namespace ---------- */
        'blank_line_after_namespace' => true,
        'blank_lines_before_namespace' => true,

        /*---------- Operator ---------- */
        'binary_operator_spaces' => true,
        'concat_space' =>  ['spacing' => 'one'],
        'no_space_around_double_colon' => true,
        'no_useless_concat_operator' => true,
        'no_useless_nullsafe_operator' => true,
        //'not_operator_with_space' => true,
        'not_operator_with_successor_space' => true,
        'operator_linebreak' => ['position' => 'beginning'],
        'ternary_operator_spaces' => true,
        'ternary_to_null_coalescing' => true,
        'unary_operator_spaces' => true,

        /*---------- PHP Tag ---------- */
        'blank_line_after_opening_tag' => true,
        'linebreak_after_opening_tag' => true,
        'no_closing_tag' => true,

        /*---------- Return Notation ---------- */
        'return_assignment' => true,

        /*---------- Semicolon ---------- */
        'no_empty_statement' => true,
        'no_singleline_whitespace_before_semicolons' => true,
        'semicolon_after_instruction' => true,

        /*---------- String ---------- */
        'explicit_string_variable' => true,
        'simple_to_complex_string_variable' => true,
        'single_quote' => true,

        /*---------- Whitespace ---------- */
        'array_indentation' => true,
        'method_chaining_indentation' => true,
        'no_spaces_around_offset' => true,
        'single_blank_line_at_eof' => true,
        'spaces_inside_parentheses' => true, // wordpress thì để ['space' => 'single']
        'statement_indentation' => true,
        'type_declaration_spaces' => true,
        'types_spaces' => true,
    ))
    // ->setIndent("\t")
    ->setLineEnding("\n")
;
