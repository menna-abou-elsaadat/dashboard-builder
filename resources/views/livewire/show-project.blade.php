<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">{{ $project->name }}</h1>
    <div id="schema" class="relative border border-gray-300 p-4 min-h-[400px]">
        @foreach ($project->tables as $table)
            <div class="table" id="table{{ $table->id }}"
                style="width: 200px;
        border: 1px solid #333;
        background: #fafafa;
        position: absolute;
        padding: 5px;

}">
                <div class="table-header"
                    style="font-weight: bold;
        text-align: center;
        margin-bottom: 5px;">
                    {{ $table->name }} {{ $table->relationship }}</div>
                <div class="columns container">
                    @foreach ($table->columns as $column)
                        <div class="column" id="column{{ $column->id }}"
                            style="border-top: 1px solid #ccc;
        padding: 3px;
        cursor: pointer;">
                            {{ $column->name }} {{ $column->data_type }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            jsPlumb.ready(function() {
                jsPlumb.setContainer("schema");

                let offsetX = 20;
                let offsetY = 20;
                let step = 100;

                document.querySelectorAll(".table").forEach(function(el, index) {
                    el.style.top = (offsetY + index * step) + "px";
                    el.style.left = (offsetX + index * step) + "px";

                    jsPlumb.draggable(el, {
                        containment: "parent"
                    });
                });
            });
        });
    </script>
</div>
