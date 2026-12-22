import PaginatedListState, { type PaginatedListParams } from 'flarum/common/states/PaginatedListState';
import type User from 'flarum/common/models/User';
export interface WhoRepliedModalListParams extends PaginatedListParams {
    filter: {
        repliedTo: string;
    };
    page?: {
        offset?: number;
        limit: number;
    };
}
export default class WhoRepliedModalState<P extends WhoRepliedModalListParams = WhoRepliedModalListParams> extends PaginatedListState<User, P> {
    constructor(params: P, page?: number);
    get type(): string;
}
