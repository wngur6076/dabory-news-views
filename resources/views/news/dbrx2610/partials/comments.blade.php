<section class="dbr-news-comments">
    <h2>{{ $comments->total() }}개의 댓글</h2>
    <form class="form-prevent-multiple-submits dbr-news-comment-form" action="{{ route('dbrbbs.comment.store') }}" method="POST">
        @csrf
        <input type="hidden" name="post_id" value="{{ $post['Id'] }}">
        <input type="hidden" name="post_no" value="{{ $postNo }}">
        <div class="dbr-news-comment-login">회원로그인</div>
        <textarea name="bd_contents" required maxlength="400" placeholder="권리침해, 욕설 및 특정 대상을 비방하는 내용은 게시할 수 없습니다."></textarea>
        <span class="counter">0 / 400</span>
        <button type="submit" class="button-prevent-multiple-submits">등록</button>
    </form>
    <div class="dbr-news-comment-tabs"><strong>최신순</strong><span>추천순</span><span>답글순</span></div>
    <ul class="dbr-news-comment-list">
        @foreach($comments as $comment)
            <li><strong>{{ $comment['C4'] }}</strong><time>{{ DataConverter::execute($comment['C1'], 'diffForHumans') }}</time><p>{{ $comment['C3'] }}</p></li>
        @endforeach
    </ul>
    @if($comments->hasPages())
        <div class="bottom-paginate">{{ $comments->links() }}</div>
    @endif
</section>
