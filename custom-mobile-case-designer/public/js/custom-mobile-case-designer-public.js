(function( $ ) {
    'use strict';

    $(document).ready(function() {
        // Check if we are on the customize page and the canvas element exists
        if ($('#cmcd-canvas').length) {
            var canvas = new fabric.Canvas('cmcd-canvas', {
                width: 500,
                height: 500,
                // selection: false // if you want to disable group selection
            });

            // Text tool
            $('#cmcd-add-text').on('click', function() {
                var text = new fabric.IText('Your Text', {
                    left: 50,
                    top: 50,
                    fontFamily: 'Arial',
                    fill: '#000000',
                    fontSize: 40
                });
                canvas.add(text);
                canvas.setActiveObject(text);
                $('#cmcd-text-controls').show();
            });

            $('#cmcd-text-input').on('input', function() {
                var activeObject = canvas.getActiveObject();
                if (activeObject && activeObject.type === 'i-text') {
                    activeObject.set('text', $(this).val());
                    canvas.renderAll();
                }
            });

            $('#cmcd-font-family').on('change', function() {
                var activeObject = canvas.getActiveObject();
                if (activeObject && activeObject.type === 'i-text') {
                    activeObject.set('fontFamily', $(this).val());
                    canvas.renderAll();
                }
            });

            $('#cmcd-text-color').on('input', function() {
                var activeObject = canvas.getActiveObject();
                if (activeObject && activeObject.type === 'i-text') {
                    activeObject.set('fill', $(this).val());
                    canvas.renderAll();
                }
            });

            $('#cmcd-font-size').on('input', function() {
                var activeObject = canvas.getActiveObject();
                if (activeObject && active.type === 'i-text') {
                    activeObject.set('fontSize', parseInt($(this).val(), 10));
                    canvas.renderAll();
                }
            });

            canvas.on('selection:created', function(e) {
                if (e.target.type === 'i-text') {
                    $('#cmcd-text-input').val(e.target.text);
                    $('#cmcd-font-family').val(e.target.fontFamily);
                    $('#cmcd-text-color').val(e.target.fill);
                    $('#cmcd-font-size').val(e.target.fontSize);
                    $('#cmcd-text-controls').show();
                } else {
                    $('#cmcd-text-controls').hide();
                }
            });

            canvas.on('selection:updated', function(e) {
                if (e.target.type === 'i-text') {
                    $('#cmcd-text-input').val(e.target.text);
                    $('#cmcd-font-family').val(e.target.fontFamily);
                    $('#cmcd-text-color').val(e.target.fill);
                    $('#cmcd-font-size').val(e.target.fontSize);
                    $('#cmcd-text-controls').show();
                } else {
                    $('#cmcd-text-controls').hide();
                }
            });

            canvas.on('selection:cleared', function() {
                $('#cmcd-text-controls').hide();
            });

            // Clipart tool
            function loadClipartCategories() {
                $.post(ajaxurl, { action: 'get_clipart_categories' }, function(response) {
                    if (response.success) {
                        var categoriesHtml = '';
                        response.data.forEach(function(category) {
                            categoriesHtml += '<button class="cmcd-clipart-category-button" data-id="' + category.term_id + '">' + category.name + '</button>';
                        });
                        $('#cmcd-clipart-categories').html(categoriesHtml);
                    }
                });
            }

            function loadClipartImages(categoryId) {
                $.post(ajaxurl, { action: 'get_clipart_images', category_id: categoryId }, function(response) {
                    if (response.success) {
                        var imagesHtml = '';
                        response.data.forEach(function(image) {
                            imagesHtml += '<img src="' + image.url + '" class="cmcd-clipart-image" data-id="' + image.id + '" style="width: 50px; height: 50px; cursor: pointer; margin: 5px;">';
                        });
                        $('#cmcd-clipart-container').html(imagesHtml);
                    }
                });
            }

            $('#cmcd-clipart-categories').on('click', '.cmcd-clipart-category-button', function() {
                var categoryId = $(this).data('id');
                loadClipartImages(categoryId);
            });

            $('#cmcd-clipart-container').on('click', '.cmcd-clipart-image', function() {
                var imageUrl = $(this).attr('src');
                fabric.Image.fromURL(imageUrl, function(img) {
                    img.set({
                        left: 100,
                        top: 100,
                        scaleX: 0.2,
                        scaleY: 0.2
                    });
                    canvas.add(img);
                }, { crossOrigin: 'Anonymous' });
            });

            loadClipartCategories();

            // Image Upload tool
            $('#cmcd-image-upload').on('change', function(e) {
                var file = e.target.files[0];
                var reader = new FileReader();
                reader.onload = function(f) {
                    var data = f.target.result;
                    fabric.Image.fromURL(data, function(img) {
                        var oImg = img.set({
                            left: 0,
                            top: 0,
                            angle: 0,
                            scaleX: 0.2,
                            scaleY: 0.2
                        }).scale(0.2);
                        canvas.add(oImg).renderAll();
                        var a = canvas.setActiveObject(oImg);
                        var dataURL = canvas.toDataURL({
                            format: 'png',
                            quality: 0.8
                        });
                    });
                };
                reader.readAsDataURL(file);
            });

            // Drawing tool
            $('#cmcd-drawing-mode').on('click', function() {
                canvas.isDrawingMode = !canvas.isDrawingMode;
                if (canvas.isDrawingMode) {
                    $(this).text('Exit Drawing Mode');
                    $('#cmcd-drawing-controls').show();
                } else {
                    $(this).text('Drawing Mode');
                    $('#cmcd-drawing-controls').hide();
                }
            });

            $('#cmcd-drawing-color').on('input', function() {
                canvas.freeDrawingBrush.color = $(this).val();
            });

            $('#cmcd-drawing-line-width').on('input', function() {
                canvas.freeDrawingBrush.width = parseInt($(this).val(), 10) || 1;
            });

            // Undo/Redo/Reset
            var history = [];
            var redoStack = [];

            function saveHistory() {
                redoStack = []; // Clear redo stack
                if (history.length > 5) {
                    history.shift();
                }
                history.push(JSON.stringify(canvas));
            }

            canvas.on('object:added', saveHistory);
            canvas.on('object:modified', saveHistory);
            // We need to handle object removal differently, maybe on a button click event

            $('#cmcd-undo').on('click', function() {
                if (history.length > 1) {
                    var currentState = history.pop();
                    redoStack.push(currentState);
                    var prevState = history[history.length - 1];
                    canvas.loadFromJSON(prevState, function() {
                        canvas.renderAll();
                    });
                }
            });

            $('#cmcd-redo').on('click', function() {
                if (redoStack.length > 0) {
                    var redoState = redoStack.pop();
                    history.push(redoState);
                    canvas.loadFromJSON(redoState, function() {
                        canvas.renderAll();
                    });
                }
            });

            $('#cmcd-reset').on('click', function() {
                canvas.clear();
                history = [];
                redoStack = [];
                saveHistory();
            });

            saveHistory(); // Initial state

            // Save design
            $('#cmcd-save-design').on('click', function() {
                var imageData = canvas.toDataURL({ format: 'png' });
                $.post(ajaxurl, { action: 'save_customized_design', image_data: imageData }, function(response) {
                    if (response.success) {
                        var designUrl = response.data.url;
                        var productId = new URLSearchParams(window.location.search).get('product_id');

                        var formData = new FormData();
                        formData.append('add-to-cart', productId);
                        formData.append('cmcd_design_url', designUrl);

                        $.ajax({
                            url: wc_add_to_cart_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'add_to_cart' ),
                            data: formData,
                            type: 'POST',
                            processData: false,
                            contentType: false,
                            success: function( response ) {
                                if (response.error && response.product_url) {
                                    window.location = response.product_url;
                                    return;
                                }
                                $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash]);
                                // Redirect to cart page
                                window.location = wc_add_to_cart_params.cart_url;
                            }
                        });
                    }
                });
            });
        }
    });

})( jQuery );
