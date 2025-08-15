<?php
/**
 * The template for displaying the customization page.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Custom_Mobile_Case_Designer
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <h1><?php _e( 'Customize Your Case', 'custom-mobile-case-designer' ); ?></h1>

        <div class="customizer-layout">
            <div class="customizer-tools">
                <!-- Text Tool -->
                <div class="tool-section">
                    <h3><?php _e( 'Text', 'custom-mobile-case-designer' ); ?></h3>
                    <button id="cmcd-add-text"><?php _e( 'Add Text', 'custom-mobile-case-designer' ); ?></button>
                    <div id="cmcd-text-controls" style="display: none;">
                        <textarea id="cmcd-text-input" rows="3" placeholder="<?php _e( 'Your Text Here', 'custom-mobile-case-designer' ); ?>"></textarea>
                        <label for="cmcd-font-family"><?php _e( 'Font:', 'custom-mobile-case-designer' ); ?></label>
                        <select id="cmcd-font-family">
                            <option>Arial</option>
                            <option>Verdana</option>
                            <option>Georgia</option>
                            <option>Courier New</option>
                            <option>Lucida Console</option>
                        </select>
                        <label for="cmcd-text-color"><?php _e( 'Color:', 'custom-mobile-case-designer' ); ?></label>
                        <input type="color" id="cmcd-text-color" value="#000000">
                        <label for="cmcd-font-size"><?php _e( 'Size:', 'custom-mobile-case-designer' ); ?></label>
                        <input type="range" id="cmcd-font-size" min="12" max="120" value="40">
                    </div>
                </div>

                <!-- Clipart Tool -->
                <div class="tool-section">
                    <h3><?php _e( 'Clipart', 'custom-mobile-case-designer' ); ?></h3>
                    <div id="cmcd-clipart-categories">
                        <!-- Clipart categories will be loaded here -->
                    </div>
                    <div id="cmcd-clipart-container">
                        <!-- Clipart images will be loaded here -->
                    </div>
                </div>

                <!-- Image Upload Tool -->
                <div class="tool-section">
                    <h3><?php _e( 'Upload Image', 'custom-mobile-case-designer' ); ?></h3>
                    <input type="file" id="cmcd-image-upload" accept="image/*">
                </div>

                <!-- Drawing Tool -->
                <div class="tool-section">
                    <h3><?php _e( 'Drawing', 'custom-mobile-case-designer' ); ?></h3>
                    <button id="cmcd-drawing-mode"><?php _e( 'Drawing Mode', 'custom-mobile-case-designer' ); ?></button>
                    <div id="cmcd-drawing-controls" style="display: none;">
                        <label for="cmcd-drawing-color"><?php _e( 'Color:', 'custom-mobile-case-designer' ); ?></label>
                        <input type="color" id="cmcd-drawing-color" value="#000000">
                        <label for="cmcd-drawing-line-width"><?php _e( 'Width:', 'custom-mobile-case-designer' ); ?></label>
                        <input type="range" id="cmcd-drawing-line-width" min="1" max="50" value="5">
                    </div>
                </div>

                <!-- Canvas Controls -->
                <div class="tool-section">
                    <h3><?php _e( 'Controls', 'custom-mobile-case-designer' ); ?></h3>
                    <button id="cmcd-undo"><?php _e( 'Undo', 'custom-mobile-case-designer' ); ?></button>
                    <button id="cmcd-redo"><?php _e( 'Redo', 'custom-mobile-case-designer' ); ?></button>
                    <button id="cmcd-reset"><?php _e( 'Reset', 'custom-mobile-case-designer' ); ?></button>
                </div>

                <!-- Save Design -->
                <div class="tool-section">
                    <button id="cmcd-save-design" class="button button-primary"><?php _e( 'Save Design', 'custom-mobile-case-designer' ); ?></button>
                </div>
            </div>
            <div class="customizer-preview">
                <!-- Product preview and canvas will go here -->
                <canvas id="cmcd-canvas"></canvas>
            </div>
        </div>

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>
