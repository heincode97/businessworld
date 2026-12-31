<?php
// typography and components demo shortcode
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode( 'dd_demo', 'dd_render_demo' );

function dd_render_demo() {
    ob_start();
    ?>
    <div class="dd-demo pd-md">
        <!-- typography headings -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Typography Headings</h2>
            <h1>Heading 1 (h1)</h1>
            <h2>Heading 2 (h2)</h2>
            <h3>Heading 3 (h3)</h3>
            <h4>Heading 4 (h4)</h4>
            <h5>Heading 5 (h5)</h5>
            <h6>Heading 6 (h6)</h6>
        </section>

        <hr>

        <!-- paragraphs and text formatting -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Body Text & Inline Elements</h2>
            <p>Paragraph text (p). Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt
                ut labore et dolore magna aliqua. Includes <strong>bold text (strong)</strong>, <em>italic text (em)</em>,
                <u>underline (u)</u>, <del>deleted text (del)</del>, and a <a href="#!">hyperlink (a)</a>.
            </p>
            <p>Second paragraph with secondary tone: Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
                ut aliquip ex ea commodo consequat.</p>
        </section>

        <hr>

        <!-- lists -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Lists</h2>
            <div style="display: flex; flex-wrap: wrap; gap: 40px;">
                <div>
                    <h4>Ordered List (ol)</h4>
                    <ol>
                        <li>Ordered list item 1</li>
                        <li>Ordered list item 2
                            <ol>
                                <li>Nested ordered item 2.1</li>
                                <li>Nested ordered item 2.2</li>
                            </ol>
                        </li>
                        <li>Ordered list item 3</li>
                    </ol>
                </div>
                <div>
                    <h4>Unordered List (ul)</h4>
                    <ul>
                        <li>Unordered list item 1</li>
                        <li>Unordered list item 2
                            <ul>
                                <li>Nested unordered item 2.1</li>
                                <li>Nested unordered item 2.2</li>
                            </ul>
                        </li>
                        <li>Unordered list item 3</li>
                    </ul>
                </div>
            </div>
        </section>

        <hr>

        <!-- blockquote -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Blockquote</h2>
            <blockquote>
                <p>Good design is as little design as possible. Less, but better — because it concentrates on the essential
                    aspects, and the products are not burdened with non-essentials.</p>
                <cite>Dieter Rams</cite>
            </blockquote>
        </section>

        <hr>

        <!-- table -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Data Table</h2>
            <table>
                <thead>
                    <tr>
                        <th>Component</th>
                        <th>Class Selector</th>
                        <th>Variants / Sizes</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Primary Button</td>
                        <td><code>.dd-btn--primary</code> / <code>.btn--primary</code></td>
                        <td>Medium (44px), Small (36px)</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>Outline Button</td>
                        <td><code>.dd-btn--outline</code> / <code>.btn--outline</code></td>
                        <td>Medium (44px), Small (36px)</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>Form Control</td>
                        <td><code>.dd-form-control</code> / <code>input</code>, <code>select</code></td>
                        <td>Base (44px), Textarea</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>Padding Utilities</td>
                        <td><code>.p-*</code>, <code>.pd-*</code>, <code>.pb-*</code></td>
                        <td>sm, md, lg, xl, xxl</td>
                        <td>Active</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <hr>

        <!-- buttons component showcase -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Buttons Component (.dd-btn / .btn)</h2>

            <!-- primary buttons -->
            <div class="dd-demo__group pb-md">
                <h4>Primary Variant (Default / .dd-btn--primary)</h4>
                <div class="dd-demo__row" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                    <a href="#!" class="dd-btn dd-btn--primary btn btn--primary">
                        <span class="dd-btn__label btn__label">Primary Medium (md)</span>
                    </a>

                    <button type="button" class="dd-btn dd-btn--primary btn btn--primary">
                        <span class="dd-btn__label btn__label">Button Element</span>
                    </button>

                    <a href="#!" class="dd-btn dd-btn--primary dd-btn--sm btn btn--primary btn--sm">
                        <span class="dd-btn__label btn__label">Primary Small (sm)</span>
                    </a>

                    <a href="#!" class="dd-btn dd-btn--primary btn btn--primary">
                        <span class="dd-btn__label btn__label">With Icon Right</span>
                        <span class="dd-btn__icon btn__icon">
                            <?php echo dd_get_icon( 'arrow-right' ); ?>
                        </span>
                    </a>

                    <a href="#!" class="dd-btn dd-btn--primary dd-btn--sm btn btn--primary btn--sm">
                        <span class="dd-btn__icon btn__icon">
                            <?php echo dd_get_icon( 'arrow-right' ); ?>
                        </span>
                        <span class="dd-btn__label btn__label">With Icon Left</span>
                    </a>
                </div>
            </div>

            <!-- outline buttons -->
            <div class="dd-demo__group pb-md">
                <h4>Outline Variant (.dd-btn--outline)</h4>
                <div class="dd-demo__row" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                    <a href="#!" class="dd-btn dd-btn--outline btn btn--outline">
                        <span class="dd-btn__label btn__label">Outline Medium (md)</span>
                    </a>

                    <button type="button" class="dd-btn dd-btn--outline btn btn--outline">
                        <span class="dd-btn__label btn__label">Button Element</span>
                    </button>

                    <a href="#!" class="dd-btn dd-btn--outline dd-btn--sm btn btn--outline btn--sm">
                        <span class="dd-btn__label btn__label">Outline Small (sm)</span>
                    </a>

                    <a href="#!" class="dd-btn dd-btn--outline btn btn--outline">
                        <span class="dd-btn__label btn__label">Outline with Icon</span>
                        <span class="dd-btn__icon btn__icon">
                            <?php echo dd_get_icon( 'arrow-right' ); ?>
                        </span>
                    </a>
                </div>
            </div>

            <!-- button states -->
            <div class="dd-demo__group pb-md">
                <h4>Button States (Disabled & is-disabled)</h4>
                <div class="dd-demo__row" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                    <button type="button" class="dd-btn dd-btn--primary btn btn--primary" disabled>
                        <span class="dd-btn__label btn__label">Disabled Button (:disabled)</span>
                    </button>

                    <a href="#!" class="dd-btn dd-btn--outline btn btn--outline is-disabled" aria-disabled="true"
                        tabindex="-1">
                        <span class="dd-btn__label btn__label">Disabled Link (.is-disabled)</span>
                    </a>

                    <button type="button" class="dd-btn dd-btn--primary dd-btn--sm btn btn--primary btn--sm" disabled>
                        <span class="dd-btn__label btn__label">Disabled Small</span>
                        <span class="dd-btn__icon btn__icon">
                            <?php echo dd_get_icon( 'arrow-right' ); ?>
                        </span>
                    </button>
                </div>
            </div>

            <!-- helper and shortcode output -->
            <div class="dd-demo__group pb-md">
                <h4>Rendered via Theme Helper & Shortcode</h4>
                <div class="dd-demo__row" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                    <?php
                    // php helper render
                    echo dd_get_button_html( array(
                        'text'    => 'dd_get_button_html()',
                        'variant' => 'primary',
                        'size'    => 'md',
                        'icon'    => 'arrow-right',
                    ) );

                    // php helper outline sm
                    echo dd_get_button_html( array(
                        'text'     => 'Helper Outline SM',
                        'variant'  => 'outline',
                        'size'     => 'sm',
                        'icon'     => 'arrow-right',
                        'icon_pos' => 'left',
                    ) );

                    // shortcode render
                    echo do_shortcode( '[dd_button text="Shortcode Primary" variant="primary" size="md"]' );
                    echo do_shortcode( '[dd_button text="Shortcode Outline SM" variant="outline" size="sm" icon="arrow-right"]' );
                    ?>
                </div>
            </div>
        </section>

        <hr>

        <!-- form elements showcase -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Form Elements & Search Form</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
                <div>
                    <h4>Input Fields</h4>
                    <div class="form-group mb-3">
                        <label for="demo-text">Text Input</label>
                        <input type="text" id="demo-text" class="dd-form-control" placeholder="Enter text here..." />
                    </div>
                    <div class="form-group mb-3">
                        <label for="demo-email">Email Input</label>
                        <input type="email" id="demo-email" class="dd-form-control" placeholder="user@example.com" />
                    </div>
                    <div class="form-group mb-3">
                        <label for="demo-select">Select Dropdown</label>
                        <select id="demo-select" class="dd-form-control">
                            <option value="">Choose an option...</option>
                            <option value="1">Option 1</option>
                            <option value="2">Option 2</option>
                        </select>
                    </div>
                </div>

                <div>
                    <h4>Textarea & Controls</h4>
                    <div class="form-group mb-3">
                        <label for="demo-textarea">Textarea</label>
                        <textarea id="demo-textarea" class="dd-form-control" rows="3"
                            placeholder="Enter your message..."></textarea>
                    </div>
                    <div class="form-group mb-3" style="display: flex; gap: 16px; align-items: center;">
                        <label style="cursor: pointer; display: flex; align-items: center; gap: 6px;">
                            <input type="checkbox" checked /> Checkbox
                        </label>
                        <label style="cursor: pointer; display: flex; align-items: center; gap: 6px;">
                            <input type="radio" name="demo-radio" checked /> Radio 1
                        </label>
                        <label style="cursor: pointer; display: flex; align-items: center; gap: 6px;">
                            <input type="radio" name="demo-radio" /> Radio 2
                        </label>
                    </div>
                </div>
            </div>

            <!-- search form demo -->
            <div class="mt-4" style="max-width: 500px;">
                <h4>Search Form Component</h4>
                <?php get_search_form(); ?>
            </div>
        </section>

        <hr>

        <!-- spacing & utility showcase -->
        <section class="dd-demo__section">
            <h2 class="dd-demo__title">Spacing Utilities (.p-*, .pd-*, .pb-*)</h2>
            <p>Padding classes re-included from team standards. Responsive on mobile (max-width: 767px):</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <div style="background-color: #f3f4f6; border: 1px dashed #9ca3af; text-align: center;" class="pd-sm">
                    <strong>.pd-sm</strong> (24px V)
                </div>
                <div style="background-color: #f3f4f6; border: 1px dashed #9ca3af; text-align: center;" class="pd-md">
                    <strong>.pd-md</strong> (40px V)
                </div>
                <div style="background-color: #f3f4f6; border: 1px dashed #9ca3af; text-align: center;" class="pd-lg">
                    <strong>.pd-lg</strong> (56px V)
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}
