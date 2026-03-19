import type { Token } from '~/types/front/Token'
import type { TokenResponseAcc } from '~/types/acc/TokenResponceAcc'

export function TokenAccToDomain(token: TokenResponseAcc): Token {
  return <Token>{
    token: token.access_token,
    refresh_token: token.refresh_token,
    type: token.token_type,
    expires_in: token.expire_in
  }
}