
    //  --------select2 js ---------
    $( document ).ready(function() {
        $(".select2").select2();
    });

    // Remembers each page's last-picked date range (named preset or custom)
    // across full page reloads, so "This Month" still reads "This Month"
    // after a refresh instead of resetting to a mismatched default.
    function dateRangeStorageKey()
    {
        return 'dateRangeFilter:' + window.location.pathname;
    }

    function readSavedDateRange()
    {
        try {
            return window.localStorage.getItem(dateRangeStorageKey());
        } catch (e) {
            return null;
        }
    }

    function saveDateRange(value)
    {
        try {
            window.localStorage.setItem(dateRangeStorageKey(), value);
        } catch (e) {
            // localStorage unavailable (private mode, etc.) - nothing to persist.
        }
    }

    setTimeout(() => {
        $( document ).ready(function() {

            $(function() {
                var $input = $('input[name="daterange"]');
                var saved = readSavedDateRange();
                var restoredFromStorage = false;

                if (saved && saved.indexOf(' - ') !== -1 && saved !== $input.val()) {
                    $input.val(saved);
                    restoredFromStorage = true;
                }

                var parts = $input.val().split(' - ');
                var initialStart = moment(parts[0], 'MM/DD/YYYY');
                var initialEnd = moment(parts[1], 'MM/DD/YYYY');

                $input.daterangepicker({
                  opens: 'left',
                  autoUpdateInput: true,
                  alwaysShowCalendars: true,
                  startDate: initialStart.isValid() ? initialStart : moment(),
                  endDate: initialEnd.isValid() ? initialEnd : moment(),
                  ranges: {
                     'Today': [moment(), moment()],
                     'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                     'This Week': [moment().startOf('week'), moment().endOf('week')],
                     'Last Week': [moment().subtract(1, 'week').startOf('week'), moment().subtract(1, 'week').endOf('week')],
                     'This Month': [moment().startOf('month'), moment().endOf('month')],
                     'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                     'This Year': [moment().startOf('year'), moment().endOf('year')]
                  },
                  locale: {
                     format: 'MM/DD/YYYY',
                     customRangeLabel: 'Custom'
                  }
                }, function(start, end, label) {
                  // Fires when the user actually applies a date selection,
                  // never during the picker's own silent initialization.
                  //
                  // IMPORTANT: at this point the library has not yet written
                  // the new range into the input's DOM value (that happens
                  // later inside its own hide()/show() flow), so reading
                  // $(this.element).val() here returns the *previous*
                  // selection, not the one just picked. Every page's filter
                  // function (getSales, getStatisticsForDashBoard, etc.)
                  // reads that same input value, so without forcing it here
                  // first, those requests always ran one click behind what
                  // the box visibly showed. Build the string from start/end
                  // directly and write it in ourselves before anything else
                  // reads the input.
                  var formatted = start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY');
                  $(this.element).val(formatted);
                  saveDateRange(formatted);
                  var cb = $(this.element).data('callback');
                  if (cb && typeof window[cb] === 'function') {
                      window[cb]();
                  }
                });

                // The restored value may differ from what the page's own
                // server-rendered content was built for (e.g. a hardcoded
                // "month to date" default) - refresh once so the listing
                // matches what the date box now shows.
                if (restoredFromStorage) {
                    var cb = $input.data('callback');
                    if (cb && typeof window[cb] === 'function') {
                        window[cb]();
                    }
                }
              });
        });

    }, 1000);
    // daterangepicker



    //  --------sidebar active transition js ---------
    $(document).on('click', '#sidebar li', function() {
        $(this).addClass('active').siblings().removeClass('active')
    });

    //  --------sidebar collapse toggle js ---------
    $(document).ready(function() {
        $("#toggleSidebar").click(function(e) {
            e.stopPropagation();
            $(".left-menu").toggleClass("hide");
            $(".content-wrapper").toggleClass("hide");
        });

        // On mobile/tablet (where the sidebar overlays the page instead of
        // sitting beside it), tapping anywhere outside the open sidebar
        // closes it again, instead of requiring a second tap on the
        // hamburger icon.
        $(document).on("click touchstart", function(e) {
            if (window.innerWidth > 1200) {
                return;
            }
            var $menu = $(".left-menu");
            if (!$menu.hasClass("hide")) {
                return;
            }
            if ($(e.target).closest(".left-menu, #toggleSidebar").length) {
                return;
            }
            $menu.removeClass("hide");
            $(".content-wrapper").removeClass("hide");
        });
    });

    // --------- left menu sidebar dropdown toggle    ---------
    $('.sub-menu ul').hide();
    $('.sub-menu a').click(function() {
        $(this).parent(".sub-menu").children("ul").slideToggle("180");
        $(this).find(".right").toggleClass("bi-caret-up-fill bi-caret-down-fill");
    });

    // ------- datatables js ------
    $(document).ready(function () {
        $('#order-table').DataTable();
    });

    // ------- full screen button ---------
    const toggleFullScreen = () => {
        let doc = window.document;
        let docEl = doc.documentElement;

        let requestFullScreen =
          docEl.requestFullscreen ||
          docEl.mozRequestFullScreen ||
          docEl.webkitRequestFullScreen ||
          docEl.msRequestFullscreen;
        let cancelFullScreen =
          doc.exitFullscreen ||
          doc.mozCancelFullScreen ||
          doc.webkitExitFullscreen ||
          doc.msExitFullscreen;

        if (
          !doc.fullscreenElement &&
          !doc.mozFullScreenElement &&
          !doc.webkitFullscreenElement &&
          !doc.msFullscreenElement
        ) {
          requestFullScreen.call(docEl);
        } else {
          cancelFullScreen.call(doc);
        }
      };

    //   $( document ).ready(function() {
    //     toggleFullScreen
    //  })
    allproducts = [];
    function getPrice(id)
    {

        product_id = id+'-product_id';
        selected_product = $("#"+product_id).val();
        var productid = $("#"+id+"-product_id").val();
        if(productid == 'Choose'){
            swal("Oops!", "Please select a product first.", "warning");
            return false;
        }




        if ($.inArray(productid, allproducts) >= 0) {

            var div = $("#setting-row"+id+" > div:parent");
            var x = $("#setting-row"+id) .prev().attr('id');

            var backway = parseInt(x.split("").reverse().join(""));

            $("input[name^='products']").each(function (index,val) {
                var id_loop = this.id;
                var product_input_id = parseInt(id_loop);

                product_id = product_input_id+'-product_id';
                lop_selected_product = $("#"+product_id).val();

                // console.log(lop_selected_product+' '+selected_product)
                if(selected_product == lop_selected_product ){
                    if(id_loop.includes('qty'))
                    {
                        var row_id = parseInt(id_loop);
                        product_id =  $("#"+row_id+"-product_id").val();

                        product_qty = product_input_id+'-qty';
                        old_value = parseInt($("#"+product_qty).val()) + 1;
                        $("#"+product_qty).val(old_value);
                        $("#"+id+"-product_id").val('');
                        $("#"+id+"-product_id"+" option").filter(function() {
                            //may want to use $.trim in here
                            return $(this).text() == 'Choose';
                          }).prop('selected', true);

                        $.ajax({
                            type: "GET",
                            url: "/get-price/"+productid,
                            success: function(data) {
                                // $("#"+id+"-sale_price").val(data.sale_price)

                                // $("#"+id+"-available-stock").css({"font-size":"12px","color":data.color,"font-weight":"bold"}).text(" Available("+data.stock+")");



                                calcualtePrice();
                            }
                        });



                                    }
                }

             });



            // return false;
        } else {
            $("input[name^='products']").each(function (index,val) {
            var id = this.id;
            // console.log(this.value+' '+id)
            if(id.includes('qty')){
                var row_id = parseInt(id);
                product_id =  $("#"+row_id+"-product_id").val();
                allproducts.push(product_id);
            }
         });

            $.ajax({
                type: "GET",
                url: "/get-price/"+productid,
                success: function(data) {
                    $("#"+id+"-sale_price").val(data.sale_price)

                    $("#"+id+"-available-stock").css({"font-size":"12px","color":data.color,"font-weight":"bold"}).text(" Available("+data.stock+")");



                    calcualtePrice();
                }
            });


        }


        // $("input[name^='products']").each(function (index,val) {
        //     var id = this.id;
        //     if(id.includes('qty')){
        //         var row_id = parseInt(id);
        //         product_id =  $("#"+row_id+"-product_id").val();
        //         allproducts.push(product_id);
        //     }
        //  });







    }

    function calcualtePrice()
    {


        var paid_amount = $("#paid_amount").val();
        var qty = $("#qty").val();
        var discount = $("#discount").val();

        var n = $("input[name^='products']").length;
        var price = 0;
        var qty = 0;
        $("input[name^='products']").each(function (index,val) {

            var id = this.id;

            var id_loop = id;
                var product_input_id = parseInt(id_loop);

                product_id = product_input_id+'-product_id';
                lop_selected_product = $("#"+product_id).val();


            if(lop_selected_product != 'Choose'){




            if(id.includes('qty')){
                var row_id = parseInt(id);
                row_qty =  $("#"+row_id+"-qty").val();
                row_price =  $("#"+row_id+"-sale_price").val();
                qty += row_qty;
                price += row_qty * row_price;
            }
        }

         });
        // var values = $("input[name='products[]']")
        //       .map(function(){return $(this).val();}).get();


        sale_price = price;
        qty = qty;





        var total_amount = parseFloat(sale_price)-parseFloat(discount);
        var subtotal = parseFloat(sale_price);
        var remaining_amount=  total_amount - parseFloat(paid_amount);
        $("#remaining_amount").val(remaining_amount);
        $("#total").val(total_amount);
        $("#remaining").text(remaining_amount);
        $("#paid").text(paid_amount);
        $("#sub_total").text(subtotal);
        $("#show_discount").text(discount);
        $("#show_total").text(total_amount);




    }



    $(document).on("change",".calculation", function () {
        calcualtePrice();
    });



    function showLoader()
    {
        // no-op: reserved for a future loading indicator
    }

    function hideLoader()
    {
        // no-op: reserved for a future loading indicator
    }

    function getStatisticsForDashBoard()
    {
        var daterange = $("#daterange").val();
        var search = $("#search").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-dashboard",
            data:{"daterange":daterange},
            success: function(data) {
                $('#searchable').html(data.html);
            }
        });

    }

    var yearlyProgressChart = null;

    function loadYearlyChart(year)
    {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "GET",
            url: "/get-yearly-chart",
            data: {"year": year},
            success: function (data) {
                renderYearlyChart(data);
            }
        });
    }

    function renderYearlyChart(data)
    {
        var el = document.querySelector("#yearly-progress-chart");
        if (!el || typeof ApexCharts === "undefined") {
            return;
        }

        var options = {
            chart: {
                height: 360,
                type: "line",
                toolbar: { show: false },
                fontFamily: "inherit"
            },
            series: [
                { name: "Purchases", type: "column", data: data.purchases },
                { name: "Production", type: "column", data: data.production },
                { name: "Sale", type: "column", data: data.sale },
                { name: "Profit", type: "line", data: data.profit }
            ],
            colors: ["#7c3aed", "#f59e0b", "#4f46e5", "#16a34a"],
            stroke: {
                width: [0, 0, 0, 3],
                curve: "smooth"
            },
            plotOptions: {
                bar: { columnWidth: "55%", borderRadius: 4 }
            },
            xaxis: { categories: data.labels },
            legend: { position: "top" },
            dataLabels: { enabled: false },
            tooltip: { shared: true, intersect: false }
        };

        if (yearlyProgressChart) {
            yearlyProgressChart.destroy();
        }

        yearlyProgressChart = new ApexCharts(el, options);
        yearlyProgressChart.render();
    }


    function getProfitLoss()
    {
        var daterange = $("#daterange").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-profit-loss",
            data:{"daterange":daterange},
            success: function(data) {
                $('#searchable').html(data.html);
            }
        });

    }


    function getDeposit()
    {
        var user_id = $("#user_id").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "GET",
            url: "/deposit-html",
            data:{"user_id":user_id},

            success: function(data) {
                $('#searchable').html(data.html);
            }
        });

    }





    function getSales()
    {
        var daterange = $("#daterange").val();
        var search = $("#search").val();
        var customer_id = $("#customer_id").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-sales",
            data:{"daterange":daterange,"search":search,"customer_id":customer_id},
            success: function(data) {
                $('#searchable').html(data.html);
                $('#searchable_pagination').html(data.phtml);
            }
        });

    }

    //  Get products


    function getProducts()
    {
        var search = $("#search").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-products",
            data:{"search":search},
            success: function(data) {
                $('#searchable').html(data.html);
                $('#searchable_pagination').html(data.phtml);
            }
        });

    }

    // Get Purchases


    function getPurchases()
    {
        var daterange = $("#daterange").val();
        var search = $("#search").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-purchases",
            data:{"daterange":daterange,"search":search},
            success: function(data) {
                $('#searchable').html(data.html);
                $('#searchable_pagination').html(data.phtml);
            }
        });

    }

    //  Get Productions
    function getProductions()
    {
        var daterange = $("#daterange").val();
        var search = $("#search").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-productions",
            data:{"daterange":daterange,"search":search},
            success: function(data) {
                $('#searchable').html(data.html);
                $('#searchable_pagination').html(data.phtml);
            }
        });

    }


    // Get expenses
    function getExpenses()
    {
        var daterange = $("#daterange").val();
        var search = $("#search").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-expenses",
            data:{"daterange":daterange,"search":search},
            success: function(data) {
                $('#searchable').html(data.html);
                $('#searchable_pagination').html(data.phtml);
            }
        });

    }

    // Get customers
    function getCustomers()
    {

        var search = $("#search").val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "POST",
            url: "/get-customers",
            data:{"search":search},
            success: function(data) {
                $('#searchable').html(data.html);
                $('#searchable_pagination').html(data.phtml);

            }
        });

    }



    $(document).on('click','.export-csv-sale',function(){

        //var restaurants_id = $('#restaurants_id').val();



        var datetimerange = $('#daterange').val();
        var search = $('#daterange').val();
        var url = "/get-csv-sales?daterange="+datetimerange+'search='+search,

        new_window = window.open(url);
    })


    $(document).on('click','.export-csv-production',function(){

        //var restaurants_id = $('#restaurants_id').val();



        var datetimerange = $('#daterange').val();
        var search = $('#daterange').val();
        var url = "/get-csv-productions?daterange="+datetimerange+'search='+search,

        new_window = window.open(url);
    })



    $(document).on('click','.export-csv-expense',function(){

        //var restaurants_id = $('#restaurants_id').val();



        var datetimerange = $('#daterange').val();
        var search = $('#daterange').val();
        var url = "/get-csv-expenses?daterange="+datetimerange+'search='+search,

        new_window = window.open(url);
    })



    $(document).on('click','.export-csv-purchase',function(){

        //var restaurants_id = $('#restaurants_id').val();



        var datetimerange = $('#daterange').val();
        var search = $('#daterange').val();
        var url = "/get-csv-purchases?daterange="+datetimerange+'search='+search,

        new_window = window.open(url);
    })


    $(document).on('click','.export-csv-product',function(){

        //var restaurants_id = $('#restaurants_id').val();



        var datetimerange = $('#daterange').val();
        var url = "/get-csv-products?daterange="+datetimerange,

        new_window = window.open(url);
    })
    function addSetting(id) {

        // 0-qty
        allproducts = [];
        $("input[name^='products']").each(function (index,val) {
            var id = this.id;
            // console.log(this.value+' '+id)
            if(id.includes('qty')){
                var row_id = parseInt(id);
                product_id =  $("#"+row_id+"-product_id").val();
                allproducts.push(product_id);
            }
         });

        $("#setting-row" +id+ "-href").attr('disabled',true)
       var OldRow = id;

            totalrows = $(".setting > .setting-row").length;
            totalrecord = $('.totalrecord-settings').length;
         var div = $(".setting > .setting-row:last");
         FirstRowId = div.attr('id');
         lastRow = FirstRowId.split("setting-row");
        //  console.log(lastRow);
        product_id = id+'-product_id';
        selected_product = $("#"+product_id).val();
        console.log(selected_product);
        if(selected_product == 'Choose'){
            swal("Oops!", "Please select a product first.", "warning");
            return false;
        }
        if($('#'+product_id).length > 1){
            product_qty = id+'-qty';
            old_value = parseInt($("#"+product_qty).val()) + 1;
            $("#"+product_qty).val(old_value);
        }else{


            var NextRow = parseInt(lastRow[1]) + 1;

            $.ajaxSetup({

              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });

            var addButton = '<a href="javascript:void(0)" class="btn btn-success " onclick="addSetting('+NextRow+')"><i class="bi bi-plus-lg"></i> Add</a>';
            var removeButton = '<a href="javascript:void(0)" class="btn btn-danger" rel='+FirstRowId+' onclick="removeSetting(this.rel)"><i class="bi bi-trash"></i></a>';
            $("#"+FirstRowId+'-btn').html(removeButton);

           //  $(".setting").append("<div class='setting-row' id='setting-row"+NextRow+"' >Hello  <a href='#' class='btn btn-success ' onclick='removeSetting("+NextRow+")'><i class='bi bi-minus-lg'></i> Remove</a></div>");

           products = [];
           $("input[name^='products']").each(function (index,val) {
               var id = this.id;
               if(id.includes('qty')){
                   var row_id = parseInt(id);
                   product_id =  $("#"+row_id+"-product_id").val();
                   products.push(product_id);
               }
            });


           //  console.log(totalrows+ ' '+ NextRow);
            $.ajax({

              type: 'get',

              url: '/add-new-row',

              data: { new_row: NextRow,totalrecord:totalrecord,"products":products },
              dataType: 'html',

              success: function (data) {
               $("#" + FirstRowId+ "-btn").html(removeButton)
                var $newRow = $(data);
                $(".setting").append($newRow);
                $newRow.find('.select2').select2();
              }
            })



        }






     }


       function removeSetting(id) {

           $("#"+id).remove();
           allproducts  = [];
           $("input[name^='products']").each(function (index,val) {
            var id = this.id;
            if(id.includes('qty')){
                var row_id = parseInt(id);
                product_id =  $("#"+row_id+"-product_id").val();
                allproducts.push(product_id);
            }
         });

         totalrows = $(".setting > .setting-row").length;
            totalrecord = $('.totalrecord-settings').length;
         var div = $(".setting > .setting-row:last");
         FirstRowId = div.attr('id');
         console.log(FirstRowId);
         lastRow = FirstRowId.split("setting-row");



         $.ajax({

            type: 'get',

            url: '/update-products',

            data: {"products":allproducts },
            dataType: 'html',

            success: function (data) {
                console.log(data);
                console.log("#" + lastRow[1]+ "-product_id");
             var $sel = $("#" + lastRow[1]+ "-product_id");
             var wasSelect2 = $sel.hasClass('select2') && $sel.data('select2');
             if (wasSelect2) { $sel.select2('destroy'); }
             $sel.html(data);
             if (wasSelect2) { $sel.select2(); }

              calcualtePrice();
            }
          })





       }


           //  Get Productions
           $("#FormData").submit(function (event) {

            event.preventDefault();

               $.ajaxSetup({
                   headers: {
                       "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                           "content"
                       ),
                   },
               });
               FormData = $("#FormData").serialize();
               $.ajax({
                   type: "POST",
                   url: '/customer',
                   data: FormData,
                   success: function (data) {
                    dropdownElement = $("#user_id");
                    dropdownElement.find('option[value='+data.data.id+']').remove();

                    var updateOptionPP = '<option value='+data.data.id+' selected>'+data.data.name+'</option>';
                    $("#user_id").append(updateOptionPP)

                    $("#add_customer").modal('hide');
                   },
               });
           });

                      //  Get Productions
                      $("#FormDataVendor").submit(function (event) {

                        event.preventDefault();

                           $.ajaxSetup({
                               headers: {
                                   "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                       "content"
                                   ),
                               },
                           });
                           FormData = $("#FormDataVendor").serialize();
                           $.ajax({
                               type: "POST",
                               url: '/vendor',
                               data: FormData,
                               success: function (data) {
                                dropdownElement = $("#user_id");
                                dropdownElement.find('option[value='+data.data.id+']').remove();

                                var updateOptionPP = '<option value='+data.data.id+' selected>'+data.data.name+'</option>';
                                $("#user_id").append(updateOptionPP)

                                $("#add_vendor").modal('hide');
                               },
                           });
                       });



                    $(document).on("click","#save-form-id", function(){
                        let $button = $(this); // Get the clicked button
                    let $form = $button.closest("form"); // Find the closest form

                    if ($form.length) {
                        $button.attr("disabled", true);

                        $form.submit()};  // Submit the form dynamically

                        setTimeout(() => {
                            $("#save-form-id").attr("disabled",false)
                        }, 2000);
                    })