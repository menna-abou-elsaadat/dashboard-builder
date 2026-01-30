<style>
    .table {
        width: 300px;
        border: 1px solid #333;
        background: #fafafa;
        position: absolute;
        padding: 5px;
    }

    .table-header {
        font-weight: bold;
        text-align: center;
        margin-bottom: 5px;
    }

    .column {
        border-top: 1px solid #ccc;
        padding: 3px;
        cursor: pointer;
    }

    .deleteItem {
        position: absolute;
        top: 5px;
        right: 5px;
        color: red;
        cursor: pointer;
        font-weight: bold;
    }
</style>
<div class="max-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div id="schema"></div> <button id="addTable">Add Table</button>

</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jsPlumb/2.15.6/js/jsplumb.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let tableCount = 0;

    function createTable(name, x = 50, y = 50) {
        tableCount++;
        const id = "table" + tableCount;
        const $table = $(
            `<div class="table" id="${id}" style="top:${y}px;left:${x}px;"><div class="deleteTable deleteItem">X</div> <div class="table-header">${name}</div> <button class="addColumn">+ Column</button> <div class="columns container"></div> </div> `
        );

        $("#schema").append($table);
        jsPlumb.draggable(
            id
        ); // Add column handler 
        $table.find(".addColumn").on("click", function() {
            const colId = id + "_col" + ($table.find(".column").length + 1);
            const $col = $(
                `<div class="column row" id="${colId}">
                    <div class=" col-md-1 deleteColumn deleteItem">X </div>
                    <input class=" col-md-8" type="text" placeholder="Column Name"/>
                     <select class=" col-md-3" name="dataType">
                        <option value="string">String</option>
                        <option value="integer">Integer</option>
                        <option value="boolean">Boolean</option>
                        <option value="date">Date</option>
                        <option value="float">Float</option>
                        <option value="text">Text</option>
                        <option value="decimal">Decimal</option>
                        <option value="double">Double</option>
                        <option value="timestamp">Timestamp</option>
                        <option value="datetime">DateTime</option>
                        <option value="time">Time</option>
                        <option value="json">JSON</option>
                        <option value="jsonb">JSONB</option>
                        <option value="uuid">UUID</option>
                        <option value="bigInteger">Big Integer</option>
                        <option value="smallInteger">Small Integer</option>
                        <option value="tinyInteger">Tiny Integer</option>
                        <option value="unsignedInteger">Unsigned Integer</option>
                        <option value="unsignedBigInteger">Unsigned Big Integer</option>
                        <option value="unsignedSmallInteger">Unsigned Small Integer</option>
                        <option value="unsignedTinyInteger">Unsigned Tiny Integer</option>
                        <option value="longText">Long Text</option>
                        <option value="mediumText">Medium Text</option>
                        <option value="enum">Enum</option>
                        <option value="set">Set</option>
                        <option value="binary">Binary</option>
                        <option value="morphs">Morphs</option>
                        <option value="nullableMorphs">Nullable Morphs</option>
                    </select>
                </div>`
            );
            $table.find(".columns").append($col);
        });
        jsPlumb.addEndpoint(id, {
            anchor: "Right",
            endpoint: "Dot",
            isSource: true,
            isTarget: true
        });
        jsPlumb.addEndpoint(id, {
            anchor: "Left",
            endpoint: "Dot",
            isSource: true,
            isTarget: true
        });
    }
    $("#addTable").on("click", function() {
        table_name_input =
            `<input type="text" class="form-control" id="table_name_input_${tableCount + 1}" placeholder="Table Name"/>`;
        createTable(table_name_input, 100 + tableCount * 50, 100);
    });
    jsPlumb.ready(function() {
        jsPlumb.setContainer("schema");
        // Default connector style with arrowhead
        jsPlumb.bind("connection", function(info) {
            //jsPlumb.makeSource(info.sourceId);
            //jsPlumb.makeTarget(info.targetId);
            // Add arrowhead overlay 
            info.connection.addOverlay(["Arrow", {
                width: 15,
                length: 15,
                location: 1
            }]);
            // Add label overlay (relation type) 
            info.connection.addOverlay(["Label", {
                label: `<select>
                            <option value="one-to-one">1:1</option>
                            <option value="one-to-many">1:N</option>
                            <option value="many-to-many">N:N</option>
                        </select>`,
                location: 0.5
            }]);
        });
    });
    // Delete table handler
    $(document).on("click", ".deleteTable", function() {
        const tableId = $(this).closest(".table").attr("id");
        jsPlumb.remove(tableId);
        $(this).closest(".table").remove();
    });

    // Delete column handler
    $(document).on("click", ".deleteColumn", function() {
        $(this).closest(".column").remove();
    });
</script>
