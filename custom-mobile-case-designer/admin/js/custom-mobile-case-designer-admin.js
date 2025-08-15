(function( $ ) {
    'use strict';

    $(document).ready(function() {
        if ( !$( '#cmcd-admin-canvas' ).length ) {
            return;
        }

        var canvas = new fabric.Canvas('cmcd-admin-canvas');
        var image = document.getElementById('cmcd-product-image');
        var customizationDataInput = document.getElementById('cmcd_customization_data');
        var imageContainer = document.getElementById('cmcd-customization-area-container');

        // Set canvas dimensions to match image
        function resizeCanvas() {
            var imageWidth = $(image).width();
            var imageHeight = $(image).height();
            canvas.setWidth(imageWidth);
            canvas.setHeight(imageHeight);
            canvas.renderAll();
        }

        // Initial resize
        resizeCanvas();

        // Resize canvas when window is resized
        $(window).on('resize', resizeCanvas);


        // Load existing customization area
        var existingData = JSON.parse(customizationDataInput.value || '{}');
        if (existingData.x && existingData.y && existingData.width && existingData.height) {
            var rect = new fabric.Rect({
                left: existingData.x,
                top: existingData.y,
                width: existingData.width,
                height: existingData.height,
                fill: 'rgba(255, 0, 0, 0.3)',
                stroke: 'red',
                strokeWidth: 1,
                selectable: true,
                lockScalingX: false,
                lockScalingY: false,
                lockRotation: true,
            });
            canvas.add(rect);
        }

        var drawingRect, isDown, origX, origY;

        canvas.on('mouse:down', function(o){
            isDown = true;
            var pointer = canvas.getPointer(o.e);
            origX = pointer.x;
            origY = pointer.y;

            // if there is an existing rect, do not draw a new one.
            if(canvas.getActiveObject()){
                return;
            }

            if(drawingRect) {
                canvas.remove(drawingRect);
            }

            drawingRect = new fabric.Rect({
                left: origX,
                top: origY,
                width: 0,
                height: 0,
                fill: 'rgba(255, 0, 0, 0.3)',
                stroke: 'red',
                strokeWidth: 1,
                selectable: true,
                lockScalingX: false,
                lockScalingY: false,
                lockRotation: true,
            });
            canvas.add(drawingRect);
        });

        canvas.on('mouse:move', function(o){
            if (!isDown || !drawingRect) return;
            var pointer = canvas.getPointer(o.e);

            if(origX > pointer.x){
                drawingRect.set({ left: Math.abs(pointer.x) });
            }
            if(origY > pointer.y){
                drawingRect.set({ top: Math.abs(pointer.y) });
            }

            drawingRect.set({ width: Math.abs(origX - pointer.x) });
            drawingRect.set({ height: Math.abs(origY - pointer.y) });
            canvas.renderAll();
        });

        canvas.on('mouse:up', function(o){
            isDown = false;
            if(drawingRect) {
                updateCustomizationData(drawingRect);
                canvas.setActiveObject(drawingRect);
                drawingRect = null;
            }
        });

        canvas.on('object:modified', function(o){
            if(o.target.type === 'rect') {
                updateCustomizationData(o.target);
            }
        });

        function updateCustomizationData(rect) {
            var nativeImage = new Image();
            nativeImage.src = image.src;
            var scaleX = rect.scaleX || 1;
            var scaleY = rect.scaleY || 1;

            var finalRect = {
                x: rect.left,
                y: rect.top,
                width: rect.width * scaleX,
                height: rect.height * scaleY,
                image_id: $('#cmcd_image_id').val(),
                scale_x: image.naturalWidth / $(image).width(),
                scale_y: image.naturalHeight / $(image).height(),
            };
            customizationDataInput.value = JSON.stringify(finalRect);
        }
    });

})( jQuery );
