import Modal, { type IInternalModalAttrs } from 'flarum/common/components/Modal';
import type Post from 'flarum/common/models/Post';
import type Mithril from 'mithril';
import WhoRepliedModalState from '../states/WhoRepliedModalState';
export interface IWhoRepliedModalAttrs extends IInternalModalAttrs {
    post: Post;
}
export default class WhoRepliedModal<CustomAttrs extends IWhoRepliedModalAttrs = IWhoRepliedModalAttrs> extends Modal<CustomAttrs> {
    users: WhoRepliedModalState;
    oninit(vnode: Mithril.Vnode<CustomAttrs, this>): void;
    className(): string;
    title(): string | any[];
    content(): JSX.Element;
}
