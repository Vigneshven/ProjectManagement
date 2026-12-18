const queueContainer = document.querySelector('[data-report-queue]');

if(queueContainer){
    const streamUrl = queueContainer.dataset.streamUrl;

    const eventSource = new EventSource(streamUrl);

    eventSource.addEventListener('batch-updates',(event)=>{
        const batches = JSON.parse(event.data);

        batches.forEach((batch)=>{
            const batchElement = document.querySelector(`[data-batch-id="${batch.id}"]`);

            if(!batchElement){
                return;
            }

            const statusElement = batchElement.querySelector('[data-batch-status]');
            const progressBar = batchElement.querySelector('[data-batch-progress-bar]');
            const progressLabel = batchElement.querySelector('[data-batch-progress-label]');

            statusElement.textContent = batch.status;
            statusElement.className=`batch-status ${batch.status.toLowerCase()}`;

            progressBar.style.width= `${batch.progress}%`;
            progressLabel.textContent = `${batch.progress}% completed`;
        })
    })
}