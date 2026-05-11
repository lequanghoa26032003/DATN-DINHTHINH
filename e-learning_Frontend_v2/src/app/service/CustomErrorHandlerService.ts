import { ErrorHandler, Injectable } from '@angular/core';

@Injectable()
export class CustomErrorHandlerService extends ErrorHandler {

  constructor() {
    super();
  }

  override handleError(error: any) {
    console.error('Application Error:', error);
    super.handleError(error);
  }
}
