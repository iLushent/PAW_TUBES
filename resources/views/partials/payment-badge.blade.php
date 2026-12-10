<span class="badge {{ $order->isPaid() ? 'bg-jade-100 text-jade-800 border border-jade-200' : 'bg-stone-100 text-stone-700 border border-stone-200' }}">{{ $order->paymentStatusLabel() }}</span>
